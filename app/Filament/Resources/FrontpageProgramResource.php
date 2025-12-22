<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageProgramResource\Pages;
use App\Filament\Resources\FrontpageProgramResource\RelationManagers;
use App\Models\FrontpageProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FrontpageProgramResource extends Resource
{
    protected static ?string $navigationGroup = 'Landing Page';
protected static ?string $navigationLabel = 'Program Unggulan';
protected static ?string $navigationIcon  = 'heroicon-o-sparkles';
protected static ?int $navigationSort = 6;
public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\TextInput::make('icon')
            ->label('IonIcon Name')
            ->placeholder('book-outline')
            ->required(),
        Forms\Components\TextInput::make('title')
            ->label('Judul Program')
            ->required(),
        Forms\Components\Textarea::make('description')
            ->label('Deskripsi Singkat')
            ->rows(3),
        Forms\Components\TextInput::make('order')
            ->label('Urutan')
            ->numeric()
            ->default(0),
        Forms\Components\Toggle::make('is_active')
            ->label('Aktif')
            ->default(true),
    ]);
}

public static function table(Table $table): Table
{
    return $table
        ->reorderable('order')
        ->defaultSort('order')
        ->columns([
            Tables\Columns\TextColumn::make('order')->sortable(),
            Tables\Columns\TextColumn::make('icon'),
            Tables\Columns\TextColumn::make('title')->searchable(),
            Tables\Columns\ToggleColumn::make('is_active'),
        ]);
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
            'index' => Pages\ListFrontpagePrograms::route('/'),
            'create' => Pages\CreateFrontpageProgram::route('/create'),
            'edit' => Pages\EditFrontpageProgram::route('/{record}/edit'),
        ];
    }
}
