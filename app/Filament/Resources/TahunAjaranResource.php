<?php

namespace App\Filament\Resources;

use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class TahunAjaranResource extends Resource
{
    protected static ?string $model = TahunAjaran::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?string $navigationLabel = 'Tahun Ajaran';
    protected static ?int $navigationSort = 98;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama')
                ->label('Tahun Ajaran')
                ->placeholder('Contoh: 2024/2025')
                ->required(),

            Forms\Components\Select::make('semester')
                ->options([
                    'Ganjil' => 'Ganjil',
                    'Genap' => 'Genap',
                ])
                ->required(),

            Forms\Components\Toggle::make('aktif')
                ->label('Tandai sebagai Tahun Aktif')
                ->helperText('Hanya satu tahun ajaran yang aktif pada satu waktu.')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('semester')->badge()->color('info'),
            Tables\Columns\IconColumn::make('aktif')->boolean()->label('Aktif'),
            Tables\Columns\TextColumn::make('updated_at')->dateTime('d M Y H:i'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => TahunAjaranResource\Pages\ListTahunAjarans::route('/'),
        ];
    }

    // Logika: hanya satu tahun ajaran aktif
    protected static function booted(): void
    {
        static::saving(function ($record) {
            if ($record->aktif) {
                static::where('id', '!=', $record->id)->update(['aktif' => false]);
            }
        });
    }
}
