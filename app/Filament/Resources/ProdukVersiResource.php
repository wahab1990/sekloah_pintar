<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukVersiResource\Pages;
use App\Models\ProdukVersi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdukVersiResource extends Resource
{
    protected static ?string $model = ProdukVersi::class;

    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationLabel = 'Versi Produk';
    protected static ?string $navigationIcon = 'heroicon-o-tag';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('produk_id')
                ->relationship('produk','nama')
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('versi')->required(),
            Forms\Components\DatePicker::make('tanggal_rilis'),
            Forms\Components\Toggle::make('is_default')->label('Versi Default'),
            Forms\Components\Textarea::make('catatan_rilis')->rows(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('produk.nama')->label('Produk'),
            Tables\Columns\TextColumn::make('versi'),
            Tables\Columns\IconColumn::make('is_default')->boolean(),
            Tables\Columns\TextColumn::make('tanggal_rilis')->date(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProdukVersis::route('/'),
            'create' => Pages\CreateProdukVersi::route('/create'),
            'edit' => Pages\EditProdukVersi::route('/{record}/edit'),
        ];
    }
}
