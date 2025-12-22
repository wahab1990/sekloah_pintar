<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers\TransactionItemRelationManager;
use App\Models\Transaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Transaksi Kantin';
    protected static ?string $pluralModelLabel = 'Transaksi Kantin';
    protected static ?string $modelLabel = 'Transaksi';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Manajemen Kantin';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('siswa_id')
                ->label('Siswa')
                ->relationship('siswa', 'nama')
                ->searchable()
                ->required()
                ->placeholder('Pilih siswa...'),

            Forms\Components\Select::make('canteen_id')
                ->label('Kantin')
                ->relationship('canteen', 'nama')
                ->searchable()
                ->required()
                ->placeholder('Pilih kantin...'),

            Forms\Components\TextInput::make('total')
                ->label('Total Transaksi')
                ->numeric()
                ->prefix('Rp')
                ->disabled()
                ->dehydrated(false), // jangan disimpan manual, update via observer
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#ID')
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('canteen.nama')
                    ->label('Kantin')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money('idr', true)
                    ->sortable()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            TransactionItemRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            // 'edit'   => Pages\EditTransaction::route('/{record}/edit'),
            'view'   => Pages\ViewTransaction::route('/{record}'),
        ];
    }
    // public static function canCreate(): bool
    // {
    //     return false;
    // }

    public static function canEdit($record): bool
    {
        return false;
    }
}
