<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NilaiKepribadianResource\Pages;
use App\Models\NilaiKepribadian;
use App\Models\Siswa;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class NilaiKepribadianResource extends Resource
{
    protected static ?string $model = NilaiKepribadian::class;
    protected static ?string $navigationIcon = 'heroicon-o-heart';
    protected static ?string $navigationLabel = 'Nilai Kepribadian';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $slug = 'nilai-kepribadian';
    protected static ?int $navigationSort = 5;
public static function canViewAny(): bool
{
    return false;
}
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Select::make('siswa_id')
                ->label('Siswa')
                ->options(Siswa::query()->pluck('nama', 'id'))
                ->searchable()
                ->required(),

            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga')
                ->options(Lembaga::query()->pluck('nama', 'id'))
                ->searchable()
                ->required(),

            Forms\Components\Select::make('tahun_ajaran_id')
                ->label('Tahun Ajaran')
                ->options(TahunAjaran::query()->pluck('nama', 'id'))
                ->searchable()
                ->required(),

            Forms\Components\Select::make('semester')
                ->label('Semester')
                ->options([
                    1 => 'Ganjil',
                    2 => 'Genap',
                ])
                ->required(),

            Forms\Components\TextInput::make('aspek')
                ->label('Aspek')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('predikat')
                ->label('Predikat')
                ->options([
                    'A' => 'A - Sangat Baik',
                    'B' => 'B - Baik',
                    'C' => 'C - Cukup',
                    'D' => 'D - Kurang',
                ])
                ->required(),

            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('semester')
                    ->label('Semester')
                    ->colors([
                        'success' => 1,
                        'warning' => 2,
                    ])
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'Ganjil' : 'Genap'),

                Tables\Columns\TextColumn::make('aspek')
                    ->label('Aspek')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('predikat')
                    ->label('Predikat')
                    ->colors([
                        'success' => 'A',
                        'info' => 'B',
                        'warning' => 'C',
                        'danger' => 'D',
                    ]),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->label('Lembaga')
                    ->options(Lembaga::pluck('nama', 'id')),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Tahun Ajaran')
                    ->options(TahunAjaran::pluck('nama', 'id')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListNilaiKepribadians::route('/'),
            'create' => Pages\CreateNilaiKepribadian::route('/create'),
            'edit' => Pages\EditNilaiKepribadian::route('/{record}/edit'),
        ];
    }
}
