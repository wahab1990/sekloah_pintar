<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageHeroResource\Pages;
use App\Models\FrontpageHero;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class FrontpageHeroResource extends Resource
{
    protected static ?string $model = FrontpageHero::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?string $navigationLabel = 'Hero Slider';
protected static ?int $navigationSort = 3;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\FileUpload::make('image')
                ->label('Gambar Slide')
                ->image()
                ->directory('frontpage/hero')
                ->required()
                ->columnSpanFull(),

            Forms\Components\TextInput::make('title')
                ->label('Judul Slide')
                ->required(),

            Forms\Components\Textarea::make('subtitle')
                ->label('Sub Judul / Deskripsi')
                ->rows(2),

            Forms\Components\TextInput::make('order')
                ->label('Urutan Tampilan (1 = pertama)')
                ->numeric()
                ->default(1)
                ->minValue(1)
                ->maxValue(50),

            Forms\Components\Toggle::make('is_active')
                ->label('Ditampilkan?')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Preview')->square(),
                Tables\Columns\TextColumn::make('title')->label('Judul')->limit(30),
                Tables\Columns\TextColumn::make('order')->label('Urutan')->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif?')
                    ->boolean(),
            ])
            ->defaultSort('order')
            ->reorderable('order')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFrontpageHeroes::route('/'),
            'create' => Pages\CreateFrontpageHero::route('/create'),
            'edit' => Pages\EditFrontpageHero::route('/{record}/edit'),
        ];
    }
}
