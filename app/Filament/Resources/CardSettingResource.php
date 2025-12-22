<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CardSettingResource\Pages;
use App\Models\CardSetting;
use App\Models\CardTemplate;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\ViewField;

class CardSettingResource extends Resource
{
    protected static ?string $model = CardSetting::class;
    protected static ?string $navigationGroup = 'Pengaturan Kartu';
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Kartu Aktif';

    public static function form(Forms\Form $form): Forms\Form
{
    return $form->schema([
        Forms\Components\Select::make('type')
    ->label('Jenis Kartu')
    ->options([
        'siswa' => 'Kartu Siswa',
        'pegawai' => 'Kartu Pegawai',
    ])
    ->required()
    ->default('siswa')   // <----- INI PENTING!
    ->columnSpanFull(),

        Forms\Components\Select::make('template_id')
    ->label('Template Kartu')
    ->relationship('template', 'name')
    ->required()
    ->searchable()
    ->default(fn () => \App\Models\CardTemplate::first()?->id),

        Forms\Components\Toggle::make('kop_kartu')->label('Kop Kartu')->default(true),
        Forms\Components\Toggle::make('barcode')->label('Barcode')->default(false),
        Forms\Components\Toggle::make('qrcode')->label('QR Code')->default(true),

        Forms\Components\ViewField::make('preview')
            ->view('filament.card-settings-preview')
            ->dehydrated(false)
            ->columnSpanFull(),
    ]);
}

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('type')->label('Jenis Kartu'),
                Tables\Columns\TextColumn::make('template.name')->label('Template'),
                Tables\Columns\IconColumn::make('kop_kartu')->label('Kop')->boolean(),
                Tables\Columns\IconColumn::make('barcode')->label('Barcode')->boolean(),
                Tables\Columns\IconColumn::make('qrcode')->label('QR Code')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCardSettings::route('/'),
            'create' => Pages\CreateCardSetting::route('/create'),
            'edit'   => Pages\EditCardSetting::route('/{record}/edit'),
        ];
    }
}
