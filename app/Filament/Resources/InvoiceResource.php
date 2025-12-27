<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use App\Models\ProdukBerkas;
use App\Services\Autopilot\AutopilotService;
use App\Services\Payment\MidtransService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Invoice';
    protected static ?string $navigationIcon = 'heroicon-o-receipt-refund';

    /* =========================
     * FORM
     * ========================= */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Invoice')
                ->schema([
                    Forms\Components\TextInput::make('nomor')->disabled(),

                    Forms\Components\Select::make('status')
                        ->options([
                            'draft' => 'Draft',
                            'menunggu' => 'Menunggu',
                            'lunas' => 'Lunas',
                            'kadaluarsa' => 'Kadaluarsa',
                            'batal' => 'Batal',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('jumlah')->numeric()->required(),
                    Forms\Components\TextInput::make('fee')->numeric()->default(0),
                    Forms\Components\TextInput::make('total_bayar')->numeric()->required(),

                    Forms\Components\DateTimePicker::make('jatuh_tempo')->seconds(false),

                    Forms\Components\TextInput::make('payment_url')
                        ->url()
                        ->visible(fn($record) => filled($record?->payment_url)),
                ])
                ->columns(2),
        ]);
    }

    /* =========================
     * TABLE
     * ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('pesanan.kode')
                    ->label('Pesanan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pesanan.pelanggan.nama')
                    ->label('Pelanggan')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'menunggu',
                        'success' => 'lunas',
                        'danger' => ['batal', 'kadaluarsa'],
                    ]),

                Tables\Columns\TextColumn::make('total_bayar')
                    ->money('IDR', true)
                    ->label('Total Bayar'),

                Tables\Columns\TextColumn::make('jatuh_tempo')
                    ->dateTime('d M Y H:i')
                    ->label('Jatuh Tempo'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                /* =========================
                 * BAYAR MIDTRANS
                 * ========================= */
                Tables\Actions\Action::make('bayar_midtrans')
                    ->label('Bayar via Midtrans')
                    ->icon('heroicon-o-credit-card')
                    ->visible(fn(Invoice $record) => $record->status === 'menunggu')
                    ->action(function (Invoice $record) {
                        $snap = app(MidtransService::class)->createSnap($record);

                        $record->update([
                            'payment_url' => $snap['snap_url'],
                        ]);

                        Notification::make()
                            ->title('Link pembayaran Midtrans dibuat')
                            ->body($snap['snap_url'])
                            ->success()
                            ->send();
                    }),

                /* =========================
                 * TANDAI LUNAS MANUAL
                 * ========================= */
                Tables\Actions\Action::make('tandai_lunas')
                    ->label('Tandai Lunas')
                    ->icon('heroicon-o-check-badge')
                    ->requiresConfirmation()
                    ->visible(fn(Invoice $record) => $record->status === 'menunggu')
                    ->action(function (Invoice $record) {
                        app(AutopilotService::class)
                            ->tandaiInvoiceLunas($record, $record->total_bayar, 'manual');

                        Notification::make()
                            ->title('Invoice ditandai LUNAS')
                            ->success()
                            ->send();
                    }),

                /* =========================
                 * DELIVERY DOWNLOAD
                 * ========================= */
                Tables\Actions\Action::make('buat_link_delivery')
                    ->label('Buat Link Delivery')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn(Invoice $record) => $record->status === 'lunas')
                    ->form([
                        Forms\Components\Select::make('berkas_id')
                            ->label('Pilih Berkas')
                            ->options(fn(Invoice $record) =>
                                ProdukBerkas::query()
                                    ->whereHas(
                                        'versi',
                                        fn($q) => $q->whereIn(
                                            'produk_id',
                                            $record->pesanan?->items()->pluck('produk_id')->toArray() ?? []
                                        )
                                    )
                                    ->where('aktif', true)
                                    ->orderByDesc('id')
                                    ->get()
                                    ->mapWithKeys(fn($b) => [
                                        $b->id => $b->nama_berkas
                                            . ' (' . $b->versi->produk->nama
                                            . ' - ' . $b->versi->versi . ')'
                                    ])
                                    ->toArray()
                            )
                            ->searchable()
                            ->required(),

                        Forms\Components\TextInput::make('expired_menit')
                            ->numeric()
                            ->default(60)
                            ->required(),
                    ])
                    ->action(function (Invoice $record, array $data) {
                        $berkas = ProdukBerkas::findOrFail($data['berkas_id']);

                        $link = app(AutopilotService::class)
                            ->buatLinkDownload($record, $berkas, (int)$data['expired_menit']);

                        Notification::make()
                            ->title('Link delivery dibuat')
                            ->body($link)
                            ->success()
                            ->send();
                    }),

                /* =========================
                 * PROVISIONING SAAS
                 * ========================= */
                Tables\Actions\Action::make('provisioning')
                    ->label('Provisioning')
                    ->icon('heroicon-o-server')
                    ->visible(fn(Invoice $record) =>
                        $record->status === 'lunas'
                        && data_get(json_decode($record->catatan, true), 'model_pembelian') === 'subdomain'
                    )
                    ->form([
                        Forms\Components\TextInput::make('domain')
                            ->required()
                            ->label('Domain / Subdomain'),

                        Forms\Components\Select::make('status')
                            ->options([
                                'aktif' => 'Aktif',
                                'pending' => 'Pending',
                            ])
                            ->required(),
                    ])
                    ->action(function (Invoice $record, array $data) {
                        $catatan = json_decode($record->catatan, true) ?? [];
                        $catatan['domain_aktif'] = $data['domain'];
                        $catatan['status_provisioning'] = $data['status'];

                        $record->update([
                            'catatan' => json_encode($catatan),
                        ]);

                        Notification::make()
                            ->title('Provisioning diperbarui')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
