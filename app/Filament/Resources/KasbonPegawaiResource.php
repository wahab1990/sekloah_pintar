<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KasbonPegawaiResource\Pages;
use App\Models\KasbonPegawai;
use App\Models\Guru;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class KasbonPegawaiResource extends Resource
{
    protected static ?string $model = KasbonPegawai::class;

    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationLabel = 'Kasbon Pegawai';

    public static function form(Form $form): Form
    {
        return $form->schema([

            /* ============================
               PILIH PEGAWAI
            ============================ */
            Forms\Components\Select::make('guru_id')
                ->label('Guru / Pegawai')
                ->options(Guru::orderBy('nama')->pluck('nama', 'id'))
                ->searchable()
                ->required(),

            /* ============================
               KODE KASBON
            ============================ */
            Forms\Components\TextInput::make('kode')
                ->label('Kode Kasbon')
                ->default(fn() => 'KSB-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)))
                ->disabled()
                ->dehydrated()
                ->unique(ignoreRecord: true),

            /* ============================
               TANGGAL PENGAJUAN
            ============================ */
            Forms\Components\DatePicker::make('tanggal_pengajuan')
                ->label('Tgl Pengajuan')
                ->default(now())
                ->required(),

            /* ============================
               JUMLAH KASBON (NUMERIC ONLY)
            ============================ */
            Forms\Components\TextInput::make('jumlah')
                ->label('Jumlah Kasbon')
                ->numeric()
                ->step('1')
                ->minValue(0)
                ->required()
                ->live(debounce: 300) // ⛔ Tidak reactive, tidak lag
                ->afterStateUpdated(function ($state, callable $set) {
                    $set('sisa', (int) $state);
                })
                ->formatStateUsing(fn($state) => $state !== null ? number_format($state, 0, ',', '.') : '')
                ->dehydrateStateUsing(fn($state) => (int) str_replace('.', '', $state)),

            /* ============================
               SISA (AUTO FOLLOW JUMLAH)
            ============================ */
            Forms\Components\TextInput::make('sisa')
                ->label('Sisa Kasbon')
                ->numeric()
                ->step('1')
                ->formatStateUsing(fn($state) => number_format($state, 0, ',', '.'))
                ->dehydrateStateUsing(fn($state) => (int) str_replace('.', '', $state))
                ->disabled()
                ->dehydrated(),

            /* ============================
               CARA POTONG
            ============================ */
            Forms\Components\Select::make('cara_potong')
                ->label('Cara Pemotongan')
                ->options([
                    'penuh' => 'Langsung Lunas (1x Potong)',
                    'cicil' => 'Cicilan Per Periode',
                ])
                ->default('cicil')
                ->required(),

            /* ============================
               CICILAN (NUMERIC)
            ============================ */
            Forms\Components\TextInput::make('cicilan_per_periode')
                ->label('Nominal Cicilan / Periode')
                ->numeric()
                ->visible(fn($get) => $get('cara_potong') === 'cicil')
                ->requiredIf('cara_potong', 'cicil'),

            /* ============================
               PERIODE MULAI
            ============================ */
            Forms\Components\TextInput::make('periode_mulai')
                ->label('Periode Mulai (YYYY-MM)')
                ->placeholder('2025-01'),

            /* ============================
               KETERANGAN
            ============================ */
            Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan Tambahan')
                ->columnSpanFull(),

            /* ============================
               STATUS
            ============================ */
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending'    => 'Pending',
                    'disetujui'  => 'Disetujui',
                    'ditolak'    => 'Ditolak',
                    'selesai'    => 'Selesai',
                ])
                ->default('pending')
                ->required(),

        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Pegawai')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_pengajuan')
                    ->label('Pengajuan')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Kasbon')
                    ->money('IDR', true),

                Tables\Columns\TextColumn::make('sisa')
                    ->label('Sisa')
                    ->money('IDR', true)
                    ->color(
                        fn($state) =>
                        $state > 0 ? 'warning' : 'success'
                    ),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'disetujui',
                        'danger'  => 'ditolak',
                        'gray'    => 'selesai',
                    ])
                    ->icons([
                        'heroicon-o-clock'          => 'pending',
                        'heroicon-o-check-circle'   => 'disetujui',
                        'heroicon-o-x-circle'       => 'ditolak',
                        'heroicon-o-document-check' => 'selesai',
                    ]),
            ])

            ->defaultSort('tanggal_pengajuan', 'desc')

            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn($record) => $record->status === 'pending'),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListKasbonPegawais::route('/'),
            'create' => Pages\CreateKasbonPegawai::route('/create'),
            'edit'   => Pages\EditKasbonPegawai::route('/{record}/edit'),
        ];
    }
}
