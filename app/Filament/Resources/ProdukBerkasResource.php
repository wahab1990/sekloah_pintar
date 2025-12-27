<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukBerkasResource\Pages;
use App\Models\ProdukBerkas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdukBerkasResource extends Resource
{
    protected static ?string $model = ProdukBerkas::class;

    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationLabel = 'Berkas Produk';
    protected static ?string $navigationIcon = 'heroicon-o-folder-arrow-down';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('produk_versi_id')
                ->relationship('versi','versi')
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('nama_berkas')->required(),
            Forms\Components\FileUpload::make('path')
                ->disk('public')
                ->directory('produk')
                ->preserveFilenames()
                ->required(),
            Forms\Components\Toggle::make('aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama_berkas'),
            Tables\Columns\TextColumn::make('versi.produk.nama')->label('Produk'),
            Tables\Columns\TextColumn::make('versi.versi')->label('Versi'),
            Tables\Columns\IconColumn::make('aktif')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProdukBerkas::route('/'),
            'create' => Pages\CreateProdukBerkas::route('/create'),
            'edit' => Pages\EditProdukBerkas::route('/{record}/edit'),
        ];
    }
}
