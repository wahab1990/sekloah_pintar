<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CanteenResource\Pages;
use App\Models\Canteen;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CanteenResource extends Resource
{
    protected static ?string $model = Canteen::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Manajemen Kantin';
    protected static ?string $modelLabel = 'Kantin';
    protected static ?string $pluralModelLabel = 'Daftar Kantin';
protected static ?int $navigationSort = 2;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama')->label('Nama Kantin')->required(),
            Forms\Components\TextInput::make('lokasi')->label('Lokasi')->required(),
            Forms\Components\Textarea::make('deskripsi')->label('Deskripsi'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama')->label('Nama Kantin')->searchable(),
            Tables\Columns\TextColumn::make('lokasi')->label('Lokasi'),
            Tables\Columns\TextColumn::make('deskripsi')->label('Deskripsi')->limit(30),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCanteens::route('/'),
            'create' => Pages\CreateCanteen::route('/create'),
            'edit' => Pages\EditCanteen::route('/{record}/edit'),
        ];
    }
}

