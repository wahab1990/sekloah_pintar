<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembayaranResource\Pages;
use App\Models\Pembayaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PembayaranResource extends Resource
{
    protected static ?string $model = Pembayaran::class;

    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Pembayaran';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Pembayaran')
                ->schema([
                    Forms\Components\Select::make('invoice_id')
                        ->relationship('invoice', 'nomor')
                        ->searchable()
                        ->required(),
                    Forms\Components\Select::make('metode')
                        ->options([
                            'manual' => 'Manual',
                            'gateway' => 'Payment Gateway',
                        ])->required(),
                    Forms\Components\TextInput::make('channel')->placeholder('QRIS / VA BCA'),
                    Forms\Components\TextInput::make('reference')->label('Reference')->nullable(),
                    Forms\Components\Select::make('status')
                        ->options([
                            'menunggu' => 'Menunggu',
                            'berhasil' => 'Berhasil',
                            'gagal' => 'Gagal',
                        ])->required(),
                    Forms\Components\TextInput::make('jumlah')->numeric()->required(),
                    Forms\Components\DateTimePicker::make('dibayar_pada')->seconds(false),
                    Forms\Components\Textarea::make('catatan')->rows(2),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice.nomor')->label('Invoice')->searchable(),
                Tables\Columns\TextColumn::make('metode')->badge(),
                Tables\Columns\TextColumn::make('channel')->toggleable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('jumlah')->money('IDR', true),
                Tables\Columns\TextColumn::make('dibayar_pada')->dateTime('d M Y H:i'),
            ])
            ->defaultSort('id','desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPembayarans::route('/'),
            'create' => Pages\CreatePembayaran::route('/create'),
            'edit' => Pages\EditPembayaran::route('/{record}/edit'),
        ];
    }
}
