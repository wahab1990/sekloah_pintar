<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PesananResource\Pages;
use App\Models\Pesanan;
use App\Models\ProdukPaket;
use App\Services\Autopilot\AutopilotService;
use App\Services\Autopilot\KodeService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PesananResource extends Resource
{
    protected static ?string $model = Pesanan::class;

    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    /* =====================
     | FORM
     ===================== */
    public static function form(Form $form): Form
    {
        return $form->schema([

            /* HEADER */
            Forms\Components\Section::make('Header Pesanan')->schema([
                Forms\Components\TextInput::make('kode')
                    ->required()
                    ->default(fn () => KodeService::kodePesanan())
                    ->disabledOn('edit'),

                Forms\Components\Select::make('pelanggan_id')
                    ->relationship('pelanggan', 'nama')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('status')
                    ->options([
                        'draft'    => 'Draft',
                        'menunggu' => 'Menunggu',
                        'lunas'    => 'Lunas',
                        'batal'    => 'Batal',
                    ])
                    ->required(),
            ])->columns(2),

            /* ITEM PESANAN */
            Forms\Components\Section::make('Item Pesanan')->schema([
                Forms\Components\Repeater::make('items')
                    ->relationship()
                    ->schema([

                        Forms\Components\Select::make('produk_paket_id')
                            ->label('Paket Produk')
                            ->options(
                                ProdukPaket::query()
                                    ->with('produk')
                                    ->get()
                                    ->mapWithKeys(fn ($p) => [
                                        $p->id => $p->produk->nama . ' — ' . $p->nama
                                    ])
                            )
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $paket = ProdukPaket::find($state);

                                if ($paket) {
                                    $set('harga', $paket->harga);
                                    $set('qty', 1);
                                    $set('subtotal', $paket->harga);
                                }
                            }),

                        Forms\Components\TextInput::make('harga')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('qty')
                            ->numeric()
                            ->default(1)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $set(
                                    'subtotal',
                                    $state * ($get('harga') ?? 0)
                                );
                            }),

                        Forms\Components\TextInput::make('subtotal')
                            ->numeric()
                            ->disabled(),
                    ])
                    ->columns(4),
            ]),

            /* TOTAL */
            Forms\Components\Section::make('Ringkasan')->schema([
                Forms\Components\TextInput::make('total')
                    ->numeric()
                    ->disabled(),
            ]),
        ]);
    }

    /* =====================
     | TABLE
     ===================== */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge(),

                Tables\Columns\TextColumn::make('total')
                    ->money('IDR', true)
                    ->label('Total'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('buat_invoice')
                    ->label('Buat Invoice')
                    ->icon('heroicon-o-document-text')
                    ->requiresConfirmation()
                    ->visible(fn (Pesanan $record) =>
                        in_array($record->status, ['draft','menunggu'])
                    )
                    ->action(function (Pesanan $record) {

                        $invoice = app(AutopilotService::class)
                            ->buatInvoiceDariPesanan($record);

                        Notification::make()
                            ->title('Invoice dibuat')
                            ->body('Nomor: '.$invoice->nomor)
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('id', 'desc');
    }

    /* =====================
     | PAGES
     ===================== */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPesanans::route('/'),
            'create' => Pages\CreatePesanan::route('/create'),
            'edit'   => Pages\EditPesanan::route('/{record}/edit'),
        ];
    }
}
