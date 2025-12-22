<?php

namespace App\Filament\Resources\TransactionResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TransactionItemRelationManager extends RelationManager
{
    protected static string $relationship = 'items';
    protected static ?string $title = 'Detail Barang';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('product_id')
                ->label('Produk')
                ->relationship('product', 'name')
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(
                    fn($state, callable $set) =>
                    $set('price', $state ? \App\Models\Product::find($state)?->price : null)
                ),

            Forms\Components\TextInput::make('quantity')
                ->label('Qty')
                ->numeric()
                ->required()
                ->default(1)
                ->reactive()
                ->afterStateUpdated(function ($state, callable $get, callable $set) {
                    $set('subtotal', (int)$state * (int)$get('price'));
                }),

            Forms\Components\TextInput::make('price')
                ->label('Harga Satuan')
                ->numeric()
                ->prefix('Rp')
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $get, callable $set) {
                    $set('subtotal', (int)$get('quantity') * (int)$state);
                }),

            Forms\Components\TextInput::make('subtotal')
                ->label('Subtotal')
                ->numeric()
                ->prefix('Rp')
                ->disabled()          // readonly di UI
                ->dehydrated(true)   // ← pastikan DIKIRIM ke DB (atau cukup hilangkan baris ini)

        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Nama Produk')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga Satuan')
                    ->money('idr', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('idr', true)
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(), // Tambah item
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
