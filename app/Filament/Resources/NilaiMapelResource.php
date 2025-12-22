<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NilaiMapelResource\Pages;
use App\Models\NilaiMapel;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;

class NilaiMapelResource extends Resource
{
    protected static ?string $model = NilaiMapel::class;
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Nilai Mapel';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $slug = 'nilai-mapel';
protected static ?int $navigationSort = 1;

public static function canViewAny(): bool
{
    return false;
}
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Utama')->schema([
                Forms\Components\Select::make('lembaga_id')
                    ->label('Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn() => auth()->user()?->isYayasan())
                    ->required(),

                Forms\Components\Select::make('tahun_ajaran_id')
                    ->label('Tahun Ajaran & Semester')
                    ->options(
                        TahunAjaran::query()
                            ->orderByDesc('id')
                            ->get()
                            ->mapWithKeys(fn ($t) => [
                                $t->id => "{$t->nama} - Semester " . ucfirst($t->semester),
                            ])
                    )
                    ->searchable()
                    ->required()
                    ->placeholder('Pilih Tahun Ajaran'),

                Forms\Components\Select::make('siswa_id')
                    ->label('Siswa')
                    ->options(fn($get) => 
                        Siswa::query()
                            ->when($get('lembaga_id'), fn($q, $id) => $q->where('lembaga_id', $id))
                            ->orderBy('nama')
                            ->pluck('nama', 'id')
                    )
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('mapel_id')
                    ->label('Mata Pelajaran')
                    ->options(fn($get) => 
                        Mapel::query()
                            ->when($get('lembaga_id'), fn($q, $id) => $q->where('lembaga_id', $id))
                            ->orderBy('nama_mapel')
                            ->pluck('nama_mapel', 'id')
                    )
                    ->searchable()
                    ->required(),
            ])->columns(2),

            Forms\Components\Section::make('Penilaian')->schema([
                Forms\Components\TextInput::make('nilai')
                    ->numeric()
                    ->label('Nilai (0–100)')
                    ->minValue(0)
                    ->maxValue(100)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('predikat', self::getPredikat($state));
                        $set('deskripsi', self::getDeskripsi($state));
                    }),

                Forms\Components\TextInput::make('predikat')
                    ->label('Predikat')
                    ->maxLength(2)
                    ->required(),

                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(2)
                    ->maxLength(500)
                    ->placeholder('Masukkan deskripsi hasil belajar siswa...'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')->label('Nama Siswa')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('mapel.nama_mapel')->label('Mata Pelajaran')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('nilai')->label('Nilai')->badge()->alignCenter()->color(fn($record) => match (true) {
                    $record->nilai >= 90 => 'success',
                    $record->nilai >= 80 => 'info',
                    $record->nilai >= 70 => 'warning',
                    default => 'danger',
                }),
                Tables\Columns\TextColumn::make('predikat')->label('Predikat')->alignCenter(),
                Tables\Columns\TextColumn::make('deskripsi')->label('Deskripsi')->limit(60),
                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->description(fn($record) => 'Semester ' . ucfirst($record->tahunAjaran->semester ?? '-')),
                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()?->isYayasan()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->label('Filter Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn() => auth()->user()?->isYayasan()),
                Tables\Filters\SelectFilter::make('mapel_id')
                    ->label('Filter Mapel')
                    ->relationship('mapel', 'nama_mapel'),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Filter Tahun Ajaran')
                    ->relationship('tahunAjaran', 'nama'),
            ])
            ->defaultSort('id', 'desc')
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
            'index'  => Pages\ListNilaiMapels::route('/'),
            'create' => Pages\CreateNilaiMapel::route('/create'),
            'edit'   => Pages\EditNilaiMapel::route('/{record}/edit'),
            'laporan' => Pages\LaporanNilaiMapel::route('/laporan'),
        ];
    }

    /** 🧠 Auto predikat & deskripsi */
    public static function getPredikat(?int $nilai): ?string
    {
        if (is_null($nilai)) return null;
        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default      => 'D',
        };
    }

    public static function getDeskripsi(?int $nilai): ?string
    {
        if (is_null($nilai)) return null;
        return match (true) {
            $nilai >= 90 => 'Sangat baik dan menguasai seluruh kompetensi.',
            $nilai >= 80 => 'Baik, memahami sebagian besar kompetensi.',
            $nilai >= 70 => 'Cukup, masih perlu peningkatan dalam beberapa aspek.',
            default      => 'Perlu bimbingan lebih lanjut dalam memahami materi.',
        };
    }
}
