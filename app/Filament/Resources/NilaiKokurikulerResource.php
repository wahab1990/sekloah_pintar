<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NilaiKokurikulerResource\Pages;
use App\Models\NilaiKokurikuler;
use App\Models\Siswa;
use App\Models\AspekKokurikuler;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Form;

class NilaiKokurikulerResource extends Resource
{
    protected static ?string $model = NilaiKokurikuler::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Nilai Ko-Kurikuler';
    protected static ?string $slug = 'nilai-kokurikuler';
    protected static ?string $pluralModelLabel = 'Nilai Ko-Kurikuler';
    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
{
    return false;
}
public static function shouldRegisterNavigation(): bool
{
    return false;
}

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Dasar')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->required(),

                    Forms\Components\Select::make('tahun_ajaran_id')
                        ->label('Tahun Ajaran')
                        ->relationship('tahunAjaran', 'nama')
                        ->required(),

                    Forms\Components\Select::make('semester')
                        ->label('Semester')
                        ->options([
                            1 => 'Ganjil',
                            2 => 'Genap',
                        ])
                        ->required(),

                    Forms\Components\Select::make('siswa_id')
                        ->label('Siswa')
                        ->relationship('siswa', 'nama')
                        ->searchable()
                        ->preload()
                        ->required(),
                ]),

            Forms\Components\Section::make('Aspek & Nilai')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('aspek_kokurikuler_id')
                        ->label('Aspek Ko-Kurikuler')
                        ->relationship('aspekKokurikuler', 'nama_aspek')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('nilai')
                        ->label('Nilai (0–100)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->reactive()
                        ->afterStateUpdated(function (callable $set, $state) {
                            if ($state === null) return;

                            $nilai = (int) $state;
                            $predikat = match (true) {
                                $nilai >= 90 => 'A',
                                $nilai >= 80 => 'B',
                                $nilai >= 70 => 'C',
                                default => 'D',
                            };
                            $deskripsi = match (true) {
                                $nilai >= 90 => 'Sangat aktif dan menjadi teladan.',
                                $nilai >= 80 => 'Aktif dan bertanggung jawab.',
                                $nilai >= 70 => 'Cukup aktif dan antusias.',
                                default => 'Kurang aktif, perlu bimbingan.',
                            };

                            $set('predikat', $predikat);
                            $set('deskripsi', $deskripsi);
                        }),

                    Forms\Components\TextInput::make('predikat')
                        ->label('Predikat')
                        ->maxLength(1)
                        ->required(),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi')
                        ->rows(3)
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('aspekKokurikuler.nama_aspek')
                    ->label('Aspek')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->sortable(),

                Tables\Columns\TextColumn::make('semester')
                    ->label('Smt')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'Ganjil' : 'Genap')
                    ->badge(),

                Tables\Columns\TextColumn::make('nilai')
                    ->sortable()
                    ->color(fn ($state) => match (true) {
                        $state >= 90 => 'success',
                        $state >= 80 => 'info',
                        $state >= 70 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('predikat')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'A' => 'success',
                        'B' => 'info',
                        'C' => 'warning',
                        'D' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->deskripsi),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->relationship('lembaga', 'nama')
                    ->label('Filter Lembaga'),

                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->relationship('tahunAjaran', 'nama')
                    ->label('Tahun Ajaran'),

                Tables\Filters\SelectFilter::make('semester')
                    ->options([
                        1 => 'Ganjil',
                        2 => 'Genap',
                    ])
                    ->label('Semester'),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNilaiKokurikulers::route('/'),
            'create' => Pages\CreateNilaiKokurikuler::route('/create'),
            'edit' => Pages\EditNilaiKokurikuler::route('/{record}/edit'),
        ];
    }
}
