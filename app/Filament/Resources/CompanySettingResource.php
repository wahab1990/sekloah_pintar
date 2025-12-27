<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanySettingResource\Pages;
use App\Models\CompanySetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompanySettingResource extends Resource
{
    protected static ?string $model = CompanySetting::class;

    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Setting Perusahaan';
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Identitas Perusahaan')
                ->schema([
                    Forms\Components\TextInput::make('nama_perusahaan')->required(),
                    Forms\Components\TextInput::make('nama_brand'),
                    Forms\Components\TextInput::make('slogan'),
                ])->columns(2),

            Forms\Components\Section::make('Logo & Branding')
                ->schema([
                    Forms\Components\FileUpload::make('logo')
                        ->disk('public')->directory('branding')->image(),
                    Forms\Components\FileUpload::make('favicon')
                        ->disk('public')->directory('branding')->image(),
                    Forms\Components\ColorPicker::make('warna_utama'),
                    Forms\Components\ColorPicker::make('warna_sekunder'),
                    Forms\Components\TextInput::make('footer_text'),
                ])->columns(2),

            Forms\Components\Section::make('Kontak')
                ->schema([
                    Forms\Components\TextInput::make('email')->email(),
                    Forms\Components\TextInput::make('no_wa')->label('WhatsApp'),
                    Forms\Components\TextInput::make('telepon'),
                    Forms\Components\TextInput::make('website')->url(),
                ])->columns(2),

            Forms\Components\Section::make('Alamat')
                ->schema([
                    Forms\Components\Textarea::make('alamat')->rows(2),
                    Forms\Components\TextInput::make('kota'),
                    Forms\Components\TextInput::make('provinsi'),
                    Forms\Components\TextInput::make('kode_pos'),
                    Forms\Components\TextInput::make('negara')->default('Indonesia'),
                ])->columns(2),

            Forms\Components\Section::make('Legal & Pajak')
                ->schema([
                    Forms\Components\TextInput::make('nama_legal'),
                    Forms\Components\TextInput::make('bentuk_usaha'),
                    Forms\Components\TextInput::make('npwp'),
                    Forms\Components\Toggle::make('pajak_aktif'),
                ])->columns(2),

            Forms\Components\Section::make('Invoice & Dokumen')
                ->schema([
                    Forms\Components\TextInput::make('prefix_invoice')->required(),
                    Forms\Components\TextInput::make('prefix_pesanan')->required(),
                    Forms\Components\TextInput::make('nama_penanggung_jawab'),
                    Forms\Components\TextInput::make('jabatan_penanggung_jawab'),
                    Forms\Components\FileUpload::make('ttd')
                        ->disk('public')->directory('ttd')->image(),
                ])->columns(2),

            Forms\Components\Toggle::make('is_active')->label('Aktifkan Setting Ini'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama_perusahaan'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
            Tables\Columns\TextColumn::make('updated_at')->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanySettings::route('/'),
            'create' => Pages\CreateCompanySetting::route('/create'),
            'edit' => Pages\EditCompanySetting::route('/{record}/edit'),
        ];
    }
}
