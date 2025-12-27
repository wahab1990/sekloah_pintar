<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentSettingResource\Pages;
use App\Models\PaymentSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentSettingResource extends Resource
{
    protected static ?string $model = PaymentSetting::class;
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Payment Gateway';
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('gateway')
                ->options(['midtrans'=>'Midtrans','tripay'=>'Tripay'])
                ->required(),

            Forms\Components\Select::make('environment')
                ->options(['sandbox'=>'Sandbox','production'=>'Production'])
                ->required(),

            Forms\Components\TextInput::make('merchant_id'),
            Forms\Components\TextInput::make('server_key')->password()->revealable(),
            Forms\Components\TextInput::make('client_key')->password()->revealable(),
            Forms\Components\TextInput::make('api_key')->password()->revealable(),
            Forms\Components\TextInput::make('private_key')->password()->revealable(),

            Forms\Components\TextInput::make('callback_url')->url(),
            Forms\Components\TextInput::make('return_url')->url(),

            Forms\Components\Toggle::make('is_active')->label('Aktifkan Gateway'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('gateway')->badge(),
            Tables\Columns\TextColumn::make('environment')->badge(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
            Tables\Columns\TextColumn::make('updated_at')->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentSettings::route('/'),
            'create' => Pages\CreatePaymentSetting::route('/create'),
            'edit' => Pages\EditPaymentSetting::route('/{record}/edit'),
        ];
    }
}
