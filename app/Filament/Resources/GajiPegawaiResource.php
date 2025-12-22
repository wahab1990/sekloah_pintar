<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GajiPegawaiResource\Pages;
use App\Models\GajiPegawai;
use App\Models\Guru;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class GajiPegawaiResource extends Resource
{
    protected static ?string $model = GajiPegawai::class;

    protected static ?string $navigationIcon  = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationLabel = 'Gaji Guru & Staff';

    /* ============================================================
     | FORM
     ============================================================ */
    public static function form(Form $form): Form
    {
        return $form->schema([



            /* ========== INFORMASI DASAR GAJI ========== */
            Forms\Components\Group::make([
                Forms\Components\Select::make('lembaga_id')
                    ->label('Lembaga')
                    ->relationship('lembaga', 'nama') // atau 'nama' sesuai tabel
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn($state, callable $set) => $set('guru_id', null)),

                Forms\Components\Select::make('guru_id')
                    ->label('Guru / Pegawai')
                    ->options(function (callable $get) {
                        $lembaga = $get('lembaga_id');

                        if (!$lembaga) {
                            return Guru::orderBy('nama')->pluck('nama', 'id');
                        }

                        return Guru::where('lembaga_id', $lembaga)
                            ->orderBy('nama')
                            ->pluck('nama', 'id');
                    })
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->disabled(fn(callable $get) => !$get('lembaga_id'))
                    ->placeholder('Pilih lembaga terlebih dahulu'),

                Forms\Components\Grid::make(3)->schema([

                    Forms\Components\Select::make('bulan')
                        ->label('Bulan')
                        ->options(
                            collect(range(1, 12))
                                ->mapWithKeys(fn($m) => [
                                    $m => Carbon::create()->month($m)->translatedFormat('F')
                                ])
                        )
                        ->required()
                        ->default(now()->month),

                    Forms\Components\TextInput::make('tahun')
                        ->label('Tahun')
                        ->numeric()
                        ->step('1')
                        ->minValue(2020)
                        ->required()
                        ->default(now()->year),

                    Forms\Components\DatePicker::make('tanggal_gajian')
                        ->label('Tanggal Gajian')
                        ->default(today()),
                ]),

                Forms\Components\TextInput::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->numeric()
                    ->step('1')
                    ->minValue(0)
                    ->required()
                    ->prefix('Rp'),
            ])->columnSpan(3),

            /* ========== KOMPONEN GAJI DINAMIS ========== */
            Forms\Components\Group::make([

                Forms\Components\Repeater::make('details')
                    ->relationship('details')
                    ->label('Komponen Gaji / Potongan')
                    ->schema([

                        Forms\Components\Select::make('tipe')
                            ->label('Jenis Komponen')
                            ->options([
                                'tunjangan' => '🟢 Tunjangan',
                                'lembur'    => '🟣 Lembur',
                                'insentif'  => '🔵 Insentif',
                                'lain'      => '⚪ Lain-lain',
                                'potongan'  => '🟠 Potongan',
                                'kasbon'    => '🔴 Kasbon (Potongan)',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('nama_komponen')
                            ->label('Nama Komponen')
                            ->required(),

                        Forms\Components\TextInput::make('qty')
                            ->label('Qty')
                            ->numeric()
                            ->step('1')
                            ->minValue(1)
                            ->default(1)
                            ->suffix('x'),

                        Forms\Components\TextInput::make('nominal')
                            ->label('Nominal')
                            ->numeric()
                            ->step('1')        // tidak bisa desimal
                            ->minValue(0)
                            ->required()
                            ->prefix('Rp')
                            ->reactive()
                            ->afterStateUpdated(function ($state, $set) {
                                // Hapus semua selain angka
                                $clean = preg_replace('/\D/', '', $state);
                                $set('nominal', $clean);
                            })
                            ->formatStateUsing(
                                fn($state) =>
                                $state !== null
                                    ? number_format((int)$state, 0, ',', '.')
                                    : '0'
                            ),

                        Forms\Components\Toggle::make('is_plus')
                            ->label('Tambah (+)')
                            ->default(true),
                    ])
                    ->columns(5)
                    ->collapsed()
                    ->itemLabel(function (array $state): string {
                        // Teks yang muncul di bar hitam saat item di-collapse
                        $nama = $state['nama_komponen'] ?? null;
                        $tipe = $state['tipe'] ?? null;

                        if ($nama && $tipe) {
                            return "{$nama} ({$tipe})";
                        }

                        if ($nama) {
                            return $nama;
                        }

                        return 'Komponen Gaji';
                    })
                    ->createItemButtonLabel('Tambah Komponen'),

            ])->columnSpan(3),

        ])->columns(3);
    }

    /* ============================================================
     | TABLE
     ============================================================ */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->badge()
                    ->color('info')
                    ->sortable(),
Tables\Columns\TextColumn::make('lembaga.nama')
    ->label('Lembaga')
    ->badge()
    ->color('info')
    ->sortable(),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('gaji_pokok')
                    ->label('Gaji Pokok')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_pendapatan')
                    ->label('Pendapatan (+)')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->color('success'),

                Tables\Columns\TextColumn::make('total_potongan')
                    ->label('Potongan (-)')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->color('danger'),

                Tables\Columns\TextColumn::make('total_kasbon')
                    ->label('Kasbon')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->color('warning'),

                Tables\Columns\TextColumn::make('total_gaji_bersih')
                    ->label('Gaji Bersih')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\BadgeColumn::make('status_pembayaran')
                    ->label('Status Bayar')
                    ->colors([
                        'gray'    => 'draft',
                        'warning' => 'pending',
                        'success' => 'lunas',
                        'danger'  => 'batal',
                    ])
                    ->icons([
                        'heroicon-o-clock'        => 'pending',
                        'heroicon-o-check-circle' => 'lunas',
                        'heroicon-o-x-circle'     => 'batal',
                        'heroicon-o-document'     => 'draft',
                    ]),

                Tables\Columns\TextColumn::make('tanggal_gajian')
                    ->label('Tanggal Gajian')
                    ->date('d M Y')
                    ->sortable(),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'draft'   => 'Draft',
                        'pending' => 'Pending',
                        'lunas'   => 'Lunas',
                        'batal'   => 'Batal',
                    ]),
            ])

            ->defaultSort('periode', 'desc')

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('slip')
                    ->label('Slip Gaji')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('gaji.slip', $record->id))
                    ->openUrlInNewTab(),

                Tables\Actions\EditAction::make()
                    ->visible(fn($record) => $record->status_pembayaran !== 'lunas'),

                Tables\Actions\Action::make('markPaid')
                    ->label('Tandai Lunas')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn($record) => $record->status_pembayaran !== 'lunas')
                    ->action(
                        fn(GajiPegawai $record) =>
                        $record->update([
                            'status_pembayaran' => 'lunas',
                            'tanggal_gajian'    => now(),
                        ])
                    ),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn($record) => $record->status_pembayaran === 'draft'),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    /* ============================================================
     | ROUTES
     ============================================================ */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGajiPegawais::route('/'),
            'create' => Pages\CreateGajiPegawai::route('/create'),
            'edit'   => Pages\EditGajiPegawai::route('/{record}/edit'),
        ];
    }
}
