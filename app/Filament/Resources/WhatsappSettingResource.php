<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WhatsappSettingResource\Pages;
use App\Models\WhatsappSetting;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class WhatsappSettingResource extends Resource
{
    protected static ?string $model = WhatsappSetting::class;
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'WhatsApp (Fonnte)';
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('token')->password()->revealable()->required(),
            Forms\Components\TextInput::make('sender')->label('Sender (opsional)'),
            Forms\Components\TextInput::make('delay')->numeric()->default(2),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('provider')->badge(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
            Tables\Columns\TextColumn::make('updated_at')->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWhatsappSettings::route('/'),
            'create' => Pages\CreateWhatsappSetting::route('/create'),
            'edit' => Pages\EditWhatsappSetting::route('/{record}/edit'),
        ];
    }
}
