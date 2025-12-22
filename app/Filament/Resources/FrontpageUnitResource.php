<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageUnitResource\Pages;
use App\Filament\Resources\FrontpageUnitResource\RelationManagers;
use App\Models\FrontpageUnit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FrontpageUnitResource extends Resource
{
    protected static ?string $model = FrontpageUnit::class;
    protected static ?string $navigationGroup = 'Landing Page';
protected static ?string $navigationLabel = 'Unit Pendidikan';
protected static ?string $navigationIcon  = 'heroicon-o-academic-cap';
protected static ?int $navigationSort = 5;
public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\TextInput::make('name')->required()->label('Nama Unit'),
        Forms\Components\TextInput::make('description')->label('Deskripsi'),
        Forms\Components\TextInput::make('order')->numeric()->default(0),
        Forms\Components\Toggle::make('is_active')->default(true),
    ]);
}

public static function table(Table $table): Table
{
    return $table->columns([
        Tables\Columns\TextColumn::make('order')->sortable(),
        Tables\Columns\TextColumn::make('name')->searchable(),
        Tables\Columns\ToggleColumn::make('is_active'),
    ])
    ->defaultSort('order');
}


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFrontpageUnits::route('/'),
            'create' => Pages\CreateFrontpageUnit::route('/create'),
            'edit' => Pages\EditFrontpageUnit::route('/{record}/edit'),
        ];
    }
}
