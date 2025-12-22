<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageGalleryResource\Pages;
use App\Filament\Resources\FrontpageGalleryResource\RelationManagers;
use App\Models\FrontpageGallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FrontpageGalleryResource extends Resource
{
    protected static ?string $model = FrontpageGallery::class;
    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?string $navigationLabel = 'Galeri Frontpage';
    protected static ?string $navigationIcon  = 'heroicon-o-photo';
    protected static ?int $navigationSort = 4;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('image')
                ->image()
                ->disk('public')
                ->directory('frontpage-gallery')
                ->required(),
            Forms\Components\TextInput::make('title'),
            Forms\Components\Textarea::make('caption')->rows(2),
            Forms\Components\TextInput::make('order')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->square(),
            Tables\Columns\TextColumn::make('title')->limit(20),
            Tables\Columns\ToggleColumn::make('is_active'),
            Tables\Columns\TextColumn::make('order')->sortable(),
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
            'index' => Pages\ListFrontpageGalleries::route('/'),
            'create' => Pages\CreateFrontpageGallery::route('/create'),
            'edit' => Pages\EditFrontpageGallery::route('/{record}/edit'),
        ];
    }
}
