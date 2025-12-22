<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WhatsappSettingResource\Pages;
use App\Models\WhatsappSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WhatsappSettingResource extends Resource
{
    protected static ?string $model = WhatsappSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?string $navigationLabel = 'WA Gateway';
protected static ?int $navigationSort = 5;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_gateway')
                ->label('Nama Gateway')
                ->default('Fonnte')
                ->disabled(),

            Forms\Components\TextInput::make('sender_number')
                ->label('Nomor WA Pengirim')
                ->placeholder('62xxxxxxx')
                ->required(),

            Forms\Components\Textarea::make('api_token')
                ->label('API Token Fonnte')
                ->required()
                ->rows(2),

            Forms\Components\Toggle::make('aktif')
                ->label('Aktif')
                ->default(true),

            Forms\Components\Section::make('Template Pesan')->schema([
                Forms\Components\Textarea::make('pesan_deposit')
                    ->label('Template Pesan Deposit')
                    ->placeholder('Halo {{nama}}, saldo Anda bertambah Rp {{nominal}}. Saldo sekarang Rp {{saldo}}.')
                    ->rows(3),

                Forms\Components\Textarea::make('pesan_transaksi')
                    ->label('Template Pesan Transaksi')
                    ->placeholder('Halo {{nama}}, Anda membeli {{produk}} Rp {{nominal}}. Sisa saldo Rp {{saldo}}.')
                    ->rows(3),
                Forms\Components\Textarea::make('pesan_withdraw')
                    ->label('Template Pesan Penarikan')
                    ->placeholder('Halo {{nama}}, penarikan saldo Rp {{nominal}} berhasil. Sisa saldo Rp {{saldo}}.')
                    ->rows(3),

            ]),

            Forms\Components\TextInput::make('test_number')
                ->label('Nomor Test WA')
                ->placeholder('62xxxxxxxxxx')
                ->helperText('Masukkan nomor WA untuk uji coba kirim pesan')
                ->reactive()
                ->afterStateUpdated(function ($state, $set) {
                    // Tidak disimpan ke DB, hanya untuk testing
                })
                ->dehydrated(false),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama_gateway')->label('Gateway'),
            Tables\Columns\TextColumn::make('sender_number')->label('Nomor WA'),
            Tables\Columns\BooleanColumn::make('aktif')->label('Aktif'),
            Tables\Columns\TextColumn::make('updated_at')->dateTime()->label('Diperbarui'),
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
