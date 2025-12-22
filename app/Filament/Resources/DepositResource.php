<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepositResource\Pages;
use App\Models\Deposit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\DB;

class DepositResource extends Resource
{
    protected static ?string $model = Deposit::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Manajemen Kantin';
    protected static ?string $modelLabel = 'Topup';
    protected static ?string $pluralModelLabel = 'Topup';
    protected static ?int $navigationSort = 14;
    public static function form(Form $form): Form
    {
        $isAdmin = auth()->user()?->role === 'yayasan';

        return $form->schema([

            Forms\Components\Select::make('siswa_id')
                ->label('Siswa')
                ->relationship('siswa', 'nama')
                ->searchable()
                ->required()
                ->disabled(!$isAdmin),

            Forms\Components\TextInput::make('amount')
                ->label('Nominal')
                ->numeric()
                ->required()
                ->disabled(!$isAdmin),

            Forms\Components\Select::make('method')
                ->label('Metode')
                ->options([
                    'cash' => 'Cash',
                    'manual' => 'Transfer Manual',
                    'tripay' => 'Pembayaran via Tripay',
                ])
                ->required()
                ->disabled(!$isAdmin),

            Forms\Components\TextInput::make('channel')
                ->label('Kode Channel (VA / QRIS / DANA / dst)')
                ->placeholder('Contoh: QRIS2, BRIVA, SHOPEEPAY')
                ->disabled(!$isAdmin),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->disabled(!$isAdmin)
                ->options([
                    'pending' => 'Pending',
                    'success' => 'Berhasil',
                    'failed'  => 'Ditolak',
                ])
                ->required(),

            Forms\Components\Textarea::make('keterangan')
                ->label('Catatan / Alasan')
                ->rows(2),

            Forms\Components\FileUpload::make('proof')
                ->label('Bukti (Jika Manual)')
                ->image()
                ->directory('bukti_topup')
                ->disk('public')
                ->openable()
                ->downloadable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')->label('Siswa')->searchable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('method')
                    ->label('Metode')
                    ->colors([
                        'primary' => 'manual',
                        'success' => 'tripay',
                    ]),

                Tables\Columns\TextColumn::make('channel')
                    ->label('Channel'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'success',
                        'danger'  => 'failed',
                    ]),

                Tables\Columns\ImageColumn::make('proof')
                    ->label('Bukti')
                    ->disk('public')
                    ->height(40),

                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i'),
            ])
            ->actions([

                Tables\Actions\EditAction::make(),

                // ✅ VERIFIKASI MANUAL
                Tables\Actions\Action::make('verify')
                    ->label('Verifikasi Manual')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->method === 'manual' && $record->status === 'pending')
                    ->modalHeading('Verifikasi Topup Manual')
                    ->modalContent(fn($record) => new HtmlString(
                        '
                        <div class="text-center space-y-4">
                            <h2 class="font-semibold text-lg">Bukti Transfer</h2>'
                            . ($record->proof
                                ? '<img src="' . asset('storage/' . $record->proof) . '" class="max-h-72 rounded-lg shadow">'
                                : '<p class="text-red-500">❌ Bukti tidak ada</p>'
                            ) .
                            '</div>'
                    ))
                    ->modalSubmitAction(false)
                    ->modalActions([

                        Tables\Actions\Action::make('accept')
                            ->label('Terima')
                            ->color('success')
                            ->icon('heroicon-o-check')
                            ->action(function ($record) {

                                // ❗ CEK: Jika sebelumnya sudah success → JANGAN tambah saldo
                                if ($record->status === 'success') {
                                    Notification::make()
                                        ->title('Tidak dapat memverifikasi!')
                                        ->danger()
                                        ->body('Saldo siswa sudah ditambahkan sebelumnya.')
                                        ->send();
                                    return;
                                }

                                // Ubah status → success
                                $record->update(['status' => 'success']);

                                // Tambah saldo sekali saja
                                $record->siswa?->increment('saldo_tabungan', $record->amount);

                                Notification::make()
                                    ->title('Topup Diverifikasi')
                                    ->success()
                                    ->body('Saldo siswa bertambah Rp ' . number_format($record->amount, 0, ',', '.'))
                                    ->send();
                            }),

                        Tables\Actions\Action::make('reject')
                            ->label('Tolak')
                            ->color('danger')
                            ->icon('heroicon-o-x-mark')
                            ->form([
                                Forms\Components\Textarea::make('reason')->label('Alasan')->required(),
                            ])
                            ->action(function ($record, $data) {
                                $record->update([
                                    'status'      => 'failed',
                                    'keterangan'  => $data['reason'],
                                ]);

                                Notification::make()
                                    ->title('❌ Topup Ditolak')
                                    ->danger()
                                    ->body("Alasan: " . $data['reason'])
                                    ->send();
                            }),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDeposits::route('/'),
            'create' => Pages\CreateDeposit::route('/create'),
            'edit' => Pages\EditDeposit::route('/{record}/edit'),
        ];
    }
}
