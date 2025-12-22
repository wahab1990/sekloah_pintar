<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsensiSiswaResource\Pages;
use App\Models\AbsensiSiswa;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\Lembaga;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class AbsensiSiswaResource extends Resource
{
    protected static ?string $model = AbsensiSiswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Absensi Siswa';
    protected static ?int $navigationSort = 30;

    // 🧾 FORM INPUT
    public static function form(Form $form): Form
    {
        $tahunAktif = TahunAjaran::where('aktif', 1)->first();

        return $form->schema([
            Forms\Components\Section::make('Data Absensi Siswa')
                ->schema([
                    Forms\Components\Select::make('siswa_id')
                        ->label('Nama Siswa')
                        ->relationship('siswa', 'nama')
                        ->searchable()
                        ->preload()
                        ->reactive()
                        ->required()
                        ->afterStateUpdated(
                            fn($state, callable $set) =>
                            $set('lembaga_id', Siswa::find($state)?->lembaga_id)
                        ),

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->disabled()
                        ->dehydrated(true) // <— wajib agar tersimpan!
                        ->required(),


                    Forms\Components\Select::make('tahun_ajaran_id')
                        ->label('Tahun Ajaran')
                        ->options(TahunAjaran::pluck('nama', 'id'))
                        ->default(TahunAjaran::where('aktif', 1)->value('id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('semester')
                        ->label('Semester')
                        ->options([
                            'ganjil' => 'Ganjil',
                            'genap' => 'Genap',
                        ])
                        ->default($tahunAktif?->semester ?? 'ganjil')
                        ->required(),

                    Forms\Components\DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->default(now())
                        ->required(),

                    Forms\Components\TimePicker::make('jam_masuk')
                        ->label('Jam Masuk')
                        ->seconds(false)
                        ->required(),

                    Forms\Components\TimePicker::make('jam_pulang')
                        ->label('Jam Pulang')
                        ->seconds(false),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'hadir' => 'Hadir',
                            'terlambat' => 'Terlambat',
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                            'alpha' => 'Alpha',
                        ])
                        ->default('hadir')
                        ->required(),

                    Forms\Components\TextInput::make('terlambat_menit')
                        ->label('Terlambat (menit)')
                        ->numeric()
                        ->minValue(0)
                        ->suffix('menit')
                        ->helperText('Selisih keterlambatan dari jadwal masuk ideal.'),

                    Forms\Components\Textarea::make('keterangan')
                        ->label('Keterangan Tambahan')
                        ->rows(3)
                        ->placeholder('Catatan seperti izin, alasan terlambat, dsb.'),
                ])
                ->columns(2)
        ]);
    }

    // 📋 TABEL
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('siswa.kelas.nama_kelas')
                    ->label('Kelas')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->badge()
                    ->color('secondary'),

                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->badge()
                    ->color(fn($state) => $state === 'ganjil' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('jam_masuk')
                    ->label('Masuk')
                    ->time('H:i'),

                Tables\Columns\TextColumn::make('jam_pulang')
                    ->label('Pulang')
                    ->time('H:i')
                    ->placeholder('-'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'hadir',
                        'warning' => 'terlambat',
                        'info' => 'izin',
                        'gray' => 'sakit',
                        'danger' => 'alpha',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'hadir',
                        'heroicon-o-clock' => 'terlambat',
                        'heroicon-o-clipboard-document-check' => 'izin',
                        'heroicon-o-heart' => 'sakit',
                        'heroicon-o-x-circle' => 'alpha',
                    ]),

                Tables\Columns\TextColumn::make('terlambat_menit')
                    ->label('Telat (mnt)')
                    ->alignCenter()
                    ->sortable()
                    ->default(0),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(40)
                    ->toggleable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'hadir' => 'Hadir',
                        'terlambat' => 'Terlambat',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'alpha' => 'Alpha',
                    ]),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Tahun Ajaran')
                    ->options(TahunAjaran::pluck('nama', 'id')),
                Tables\Filters\SelectFilter::make('semester')
                    ->label('Semester')
                    ->options([
                        'ganjil' => 'Ganjil',
                        'genap' => 'Genap',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->icon('heroicon-o-eye')
                    ->color('info'),
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil-square'),
                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // 🧭 HALAMAN
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbsensiSiswas::route('/'),
            'create' => Pages\CreateAbsensiSiswa::route('/create'),
            'edit' => Pages\EditAbsensiSiswa::route('/{record}/edit'),
        ];
    }
}
