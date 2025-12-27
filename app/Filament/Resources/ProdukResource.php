<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukResource\Pages;
use App\Models\Produk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdukResource extends Resource
{
    protected static ?string $model = Produk::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Produk';
    protected static ?string $navigationIcon = 'heroicon-o-cube';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Produk')->schema([
                Forms\Components\TextInput::make('kode')
                    ->required()
                    ->unique(ignoreRecord: true),

                Forms\Components\TextInput::make('nama')
                    ->required(),

                Forms\Components\TextInput::make('kategori'),

                Forms\Components\TextInput::make('stack'),
                Forms\Components\TextInput::make('versi_stack'),
            ])->columns(2),

            Forms\Components\Section::make('Deskripsi')->schema([
                Forms\Components\Textarea::make('deskripsi_singkat')
                    ->rows(2),

                Forms\Components\RichEditor::make('deskripsi'),
                Forms\Components\RichEditor::make('fitur'),
            ]),

            Forms\Components\Section::make('Pengaturan')->schema([
                Forms\Components\Select::make('delivery_type')
                    ->options([
                        'saas' => 'SaaS',
                        'source_code' => 'Source Code',
                    ])
                    ->required(),

                Forms\Components\Select::make('tipe_penjualan')
                    ->options([
                        'lepas' => 'Lepas',
                        'langganan' => 'Langganan',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('masa_aktif_default')
                    ->numeric()
                    ->label('Masa Aktif Default (hari)'),

                Forms\Components\Toggle::make('aktif')
                    ->default(true),
            ])->columns(2),

            Forms\Components\TextInput::make('link_demo')
                ->url()
                ->label('Link Demo'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode')->searchable(),
                Tables\Columns\TextColumn::make('nama')->searchable(),
                Tables\Columns\TextColumn::make('kategori'),
                Tables\Columns\IconColumn::make('aktif')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->date(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProduks::route('/'),
            'create' => Pages\CreateProduk::route('/create'),
            'edit'   => Pages\EditProduk::route('/{record}/edit'),
        ];
    }
}
