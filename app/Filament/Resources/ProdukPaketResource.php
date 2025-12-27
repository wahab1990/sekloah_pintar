<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukPaketResource\Pages;
use App\Models\ProdukPaket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdukPaketResource extends Resource
{
    protected static ?string $model = ProdukPaket::class;

    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Paket Produk';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    /* =====================
     | FORM
     ===================== */
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Paket')->schema([

                Forms\Components\Select::make('produk_id')
                    ->relationship('produk', 'nama')
                    ->searchable()
                    ->required()
                    ->label('Produk'),

                Forms\Components\TextInput::make('kode')
                    ->required()
                    ->unique(ignoreRecord: true),

                Forms\Components\TextInput::make('nama')
                    ->required(),

                Forms\Components\Select::make('jenis')
                    ->required()
                    ->options([
                        'lepas'      => 'Lepas',
                        'langganan'  => 'Langganan',
                        'tambahan'   => 'Tambahan',
                    ]),

                Forms\Components\Select::make('periode')
                    ->required()
                    ->options([
                        'sekali'  => 'Sekali Bayar',
                        'bulanan' => 'Bulanan',
                        'tahunan' => 'Tahunan',
                    ]),
            ])->columns(2),

            Forms\Components\Section::make('Harga & Masa Aktif')->schema([

                Forms\Components\TextInput::make('harga')
                    ->numeric()
                    ->required()
                    ->prefix('Rp'),

                Forms\Components\TextInput::make('biaya_setup')
                    ->numeric()
                    ->default(0)
                    ->prefix('Rp'),

                Forms\Components\TextInput::make('masa_aktif')
                    ->numeric()
                    ->label('Masa Aktif (hari)')
                    ->helperText('Kosongkan / 0 untuk tidak kedaluwarsa'),
            ])->columns(3),

            Forms\Components\Section::make('Deskripsi')->schema([
                Forms\Components\Textarea::make('deskripsi')
                    ->rows(3),
            ]),

            Forms\Components\Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),

        ]);
    }

    /* =====================
     | TABLE
     ===================== */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('produk.nama')
                    ->label('Produk')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Paket')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('jenis')
                    ->colors([
                        'primary' => 'lepas',
                        'success' => 'langganan',
                        'warning' => 'tambahan',
                    ]),

                Tables\Columns\BadgeColumn::make('periode')
                    ->colors([
                        'gray'    => 'sekali',
                        'info'    => 'bulanan',
                        'success' => 'tahunan',
                    ]),

                Tables\Columns\TextColumn::make('harga')
                    ->money('IDR', true),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('created_at')
                    ->date('d M Y'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('id', 'desc');
    }

    /* =====================
     | PAGES
     ===================== */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProdukPakets::route('/'),
            'create' => Pages\CreateProdukPaket::route('/create'),
            'edit'   => Pages\EditProdukPaket::route('/{record}/edit'),
        ];
    }
}
