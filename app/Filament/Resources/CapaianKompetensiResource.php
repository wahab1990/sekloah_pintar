<?php

namespace App\Filament\Resources;

use App\Models\CapaianKompetensi;
use App\Models\Lembaga;
use App\Models\Mapel;
use App\Models\Kelas;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class CapaianKompetensiResource extends Resource
{
    protected static ?string $model = CapaianKompetensi::class;
    protected static ?string $navigationGroup = 'Kurikulum Merdeka';
    protected static ?string $navigationLabel = 'Capaian Kompetensi (CP)';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
protected static ?int $navigationSort = 4;
public static function canViewAny(): bool
{
    return false;
}
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga')
                ->relationship('lembaga', 'nama')
                ->visible(fn() => auth()->user()?->isYayasan())
                ->required(),

            Forms\Components\Select::make('mapel_id')
                ->label('Mata Pelajaran')
                ->relationship('mapel', 'nama_mapel')
                ->required(),

            Forms\Components\Select::make('kelas_id')
                ->label('Kelas')
                ->relationship('kelas', 'nama_kelas')
                ->required(),

            Forms\Components\TextInput::make('kode_cp')
                ->label('Kode CP')
                ->required()
                ->maxLength(50),

            Forms\Components\Textarea::make('uraian')
                ->label('Uraian Capaian')
                ->rows(3)
                ->required(),

            Forms\Components\Select::make('fase')
                ->label('Fase')
                ->options([
                    'A' => 'Fase A (Kelas 1-2)',
                    'B' => 'Fase B (Kelas 3-4)',
                    'C' => 'Fase C (Kelas 5-6)',
                    'D' => 'Fase D (Kelas 7-9)',
                ])
                ->required(),

            Forms\Components\Toggle::make('aktif')
                ->label('Aktif')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_cp')->label('Kode CP')->searchable(),
                Tables\Columns\TextColumn::make('mapel.nama_mapel')->label('Mapel'),
                Tables\Columns\TextColumn::make('kelas.nama_kelas')->label('Kelas'),
                Tables\Columns\TextColumn::make('fase')->label('Fase')->badge()->color('info'),
                Tables\Columns\IconColumn::make('aktif')->boolean(),
            ])
            ->defaultSort('kode_cp', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => CapaianKompetensiResource\Pages\ListCapaianKompetensis::route('/'),
            'create' => CapaianKompetensiResource\Pages\CreateCapaianKompetensi::route('/create'),
            'edit' => CapaianKompetensiResource\Pages\EditCapaianKompetensi::route('/{record}/edit'),
        ];
    }
}
