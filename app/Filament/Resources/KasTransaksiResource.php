<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KasTransaksiResource\Pages;
use App\Models\KasTransaksi;
use App\Models\Lembaga;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class KasTransaksiResource extends Resource
{
    protected static ?string $model = KasTransaksi::class;

    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Kas Masuk & Keluar';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?int    $navigationSort  = 10;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Transaksi')
                ->schema([

                    Forms\Components\Hidden::make('yayasan_id')
                        ->default(1)
                        ->dehydrated(true),

                    Forms\Components\DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->required(),

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->options(Lembaga::orderBy('nama')->pluck('nama', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('tipe')
                        ->label('Tipe Transaksi')
                        ->options([
                            'masuk'  => 'Kas Masuk',
                            'keluar' => 'Kas Keluar',
                        ])
                        ->required()
                        ->reactive(),

                    Forms\Components\TextInput::make('kategori')
                        ->label('Kategori')
                        ->placeholder('SPP, Gaji, Kantin, Operasional, Donasi, dll.')
                        ->required(),

                    Forms\Components\Select::make('metode')
                        ->label('Metode Pembayaran')
                        ->options([
                            'tunai'    => 'Tunai',
                            'transfer' => 'Transfer',
                            'qris'     => 'QRIS',
                            'lainnya'  => 'Lainnya',
                        ])
                        ->default('tunai'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Nominal & Keterangan')
                ->schema([
                    Forms\Components\TextInput::make('nominal')
                        ->label('Nominal')
                        ->numeric()
                        ->minValue(1)
                        ->required()
                        ->prefix('Rp'),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Keterangan')
                        ->rows(3)
                        ->placeholder('Contoh: Pembayaran SPP bulan Januari, Pembayaran gaji guru, Pembelian ATK, dll.'),

                    Forms\Components\FileUpload::make('bukti')
                        ->label('Bukti Transaksi (Opsional)')
                        ->directory('bukti/kas')
                        ->image()
                        ->imagePreviewHeight('120')
                        ->openable()
                        ->downloadable(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Status & Sumber')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'draft'      => 'Draft',
                            'disetujui'  => 'Disetujui',
                        ])
                        ->default('draft'),

                    Forms\Components\TextInput::make('sumber')
                        ->label('Sumber Modul')
                        ->placeholder('Manual, Gaji, Kantin, Payment, dll.')
                        ->default('Manual'),

                    Forms\Components\TextInput::make('referensi_id')
                        ->label('ID Referensi (jika otomatis)')
                        ->numeric()
                        ->nullable(),
                ])
                ->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->badge(),

                TextColumn::make('tipe')
                    ->label('Tipe')
                    ->badge()
                    ->colors([
                        'success' => 'masuk',
                        'danger'  => 'keluar',
                    ])
                    ->formatStateUsing(fn($state) => $state === 'masuk' ? 'Masuk' : 'Keluar'),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->searchable(),

                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->money('idr', true),

                TextColumn::make('metode')
                    ->label('Metode'),
            ])

            ->filters([
                Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('dari'),
                        Forms\Components\DatePicker::make('sampai'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when($data['dari'] ?? null, fn($q, $v) => $q->where('tanggal', '>=', $v))
                            ->when($data['sampai'] ?? null, fn($q, $v) => $q->where('tanggal', '<=', $v));
                    }),

                SelectFilter::make('lembaga_id')
                    ->label('Lembaga')
                    ->options(Lembaga::orderBy('nama')->pluck('nama', 'id')),

                SelectFilter::make('tipe')
                    ->label('Tipe')
                    ->options([
                        'masuk'  => 'Masuk',
                        'keluar' => 'Keluar',
                    ]),
            ])

            ->defaultSort('tanggal', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListKasTransaksis::route('/'),
            'create' => Pages\CreateKasTransaksi::route('/create'),
            'edit'   => Pages\EditKasTransaksi::route('/{record}/edit'),
        ];
    }
}
