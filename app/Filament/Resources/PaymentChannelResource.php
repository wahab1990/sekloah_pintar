<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentChannelResource\Pages;
use App\Models\PaymentChannel;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class PaymentChannelResource extends Resource
{
    protected static ?string $model = PaymentChannel::class;
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Channel Pembayaran';
    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Select::make('gateway')
                ->options(['midtrans'=>'Midtrans','tripay'=>'Tripay'])
                ->required(),
            Forms\Components\TextInput::make('kode')->required(),
            Forms\Components\TextInput::make('nama')->required(),
            Forms\Components\Select::make('tipe')
                ->options([
                    'va'=>'Virtual Account',
                    'qris'=>'QRIS',
                    'ewallet'=>'E-Wallet',
                    'cstore'=>'Convenience Store',
                ])->required(),
            Forms\Components\TextInput::make('biaya_admin')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ])->columns(2);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('gateway')->badge(),
            Tables\Columns\TextColumn::make('nama'),
            Tables\Columns\TextColumn::make('tipe')->badge(),
            Tables\Columns\TextColumn::make('biaya_admin')->money('IDR'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentChannels::route('/'),
            'create' => Pages\CreatePaymentChannel::route('/create'),
            'edit' => Pages\EditPaymentChannel::route('/{record}/edit'),
        ];
    }
}
