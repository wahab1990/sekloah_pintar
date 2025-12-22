<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalAbsensiResource\Pages;
use App\Models\JadwalAbsensi;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class JadwalAbsensiResource extends Resource
{
    protected static ?string $model = JadwalAbsensi::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Jadwal Absensi';
protected static ?int $navigationSort = 19;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('hari')
                ->label('Hari')
                ->options([
                    'Senin' => 'Senin',
                    'Selasa' => 'Selasa',
                    'Rabu' => 'Rabu',
                    'Kamis' => 'Kamis',
                    'Jumat' => 'Jumat',
                    'Sabtu' => 'Sabtu',
                    'Minggu' => 'Minggu',
                ])
                ->required(),

            Forms\Components\TimePicker::make('jam_masuk')
                ->label('Jam Masuk')
                ->required(),

            Forms\Components\TimePicker::make('jam_pulang')
                ->label('Jam Pulang')
                ->required(),

            Forms\Components\TextInput::make('keterangan')
                ->label('Keterangan')
                ->placeholder('Contoh: Jadwal umum / Hari Jumat khusus'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hari')->label('Hari')->sortable(),
                Tables\Columns\TextColumn::make('jam_masuk')->label('Masuk')->sortable(),
                Tables\Columns\TextColumn::make('jam_pulang')->label('Pulang')->sortable(),
                Tables\Columns\TextColumn::make('keterangan')->label('Keterangan')->limit(30),
            ])
            ->defaultSort('id', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwalAbsensis::route('/'),
            'create' => Pages\CreateJadwalAbsensi::route('/create'),
            'edit' => Pages\EditJadwalAbsensi::route('/{record}/edit'),
        ];
    }
}
