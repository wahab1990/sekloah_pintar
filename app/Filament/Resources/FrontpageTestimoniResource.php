<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageTestimoniResource\Pages;
use App\Models\FrontpageTestimoni;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FrontpageTestimoniResource extends Resource
{
    protected static ?string $model = FrontpageTestimoni::class;
    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?string $navigationLabel = 'Testimoni';
    protected static ?string $navigationIcon  = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $slug = 'frontpage-testimoni';
protected static ?int $navigationSort = 7;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Testimoni')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Foto Profil')
                        ->image()
                        ->circleCropper()
                        ->imageEditor()
                        ->required()
                        ->disk('public')
                        ->directory('frontpage/testimoni')
                        ->helperText('Disarankan: 500x500px, foto wajah yang jelas.'),

                    Forms\Components\TextInput::make('nama')
                        ->label('Nama')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('role')
                        ->label('Sebagai')
                        ->placeholder('Orang Tua / Alumni / Santri')
                        ->maxLength(100),

                    Forms\Components\Textarea::make('isi')
                        ->label('Isi Testimoni')
                        ->rows(4)
                        ->required()
                        ->maxLength(400)
                        ->helperText('Sebaiknya tidak lebih dari 400 karakter.'),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Tampil di Frontpage')
                        ->default(true),
                ])->columns(2),

            Forms\Components\Section::make('Urutan Tampilan')
                ->schema([
                    Forms\Components\TextInput::make('order')
                        ->numeric()
                        ->label('Urutan')
                        ->default(0)
                        ->helperText('Angka lebih kecil → tampil lebih di atas.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('order') // 🔥 Drag & Drop
            ->defaultSort('order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('')
                    ->circular()
                    ->size(50),

                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('role')
                    ->label('Dari')
                    ->searchable()
                    ->color('gray')
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Publikasi'),

                Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Publikasi')
                    ->trueLabel('Aktif')
                    ->falseLabel('Disembunyikan')
                    ->placeholder('Semua'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListFrontpageTestimonis::route('/'),
            'create' => Pages\CreateFrontpageTestimoni::route('/create'),
            'edit' => Pages\EditFrontpageTestimoni::route('/{record}/edit'),
        ];
    }
}
