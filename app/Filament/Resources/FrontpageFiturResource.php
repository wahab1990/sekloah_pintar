<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageFiturResource\Pages;
use App\Models\FrontpageFitur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FrontpageFiturResource extends Resource
{
    protected static ?string $model = FrontpageFitur::class;
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?string $navigationLabel = 'Fitur Landing Page';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\ViewField::make('link_ionicons')
            ->view('forms.components.link-ionicons')
            ->columnSpanFull(),

        Forms\Components\TextInput::make('judul')
            ->label('Judul Fitur')
            ->placeholder('Contoh: Manajemen Santri')
            ->required()
            ->maxLength(50),

        Forms\Components\TextInput::make('ikon')
            ->label('Nama Ikon Ionicons')
            ->placeholder('Contoh: home-outline')
            ->required()
            ->maxLength(50),

        Forms\Components\TextInput::make('urutan')
            ->label('Urutan Tampilan')
            ->numeric()
            ->default(0)
            ->helperText('Semakin kecil angkanya, semakin atas posisinya.'),

        Forms\Components\Toggle::make('aktif')
            ->label('Tampilkan di Landing Page?')
            ->default(true)
            ->inline(false),
    ])->columns(1);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ikon')
                    ->label('Ikon (nama)')
                    ->searchable()
                    ->formatStateUsing(fn($state) => "<span style='font-family:monospace;'>{$state}</span>")
                    ->html(),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable(),

                Tables\Columns\IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->defaultSort('urutan')
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFrontpageFiturs::route('/'),
            'create' => Pages\CreateFrontpageFitur::route('/create'),
            'edit' => Pages\EditFrontpageFitur::route('/{record}/edit'),
        ];
    }
}
