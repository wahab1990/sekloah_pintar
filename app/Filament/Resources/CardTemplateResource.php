<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CardTemplateResource\Pages;
use App\Models\CardTemplate;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class CardTemplateResource extends Resource
{
    protected static ?string $model = CardTemplate::class;
    protected static ?string $navigationGroup = 'Pengaturan Kartu';
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Template Kartu';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nama Template')->required(),
            Forms\Components\Select::make('type')
                ->label('Jenis Kartu')
                ->options(['siswa' => 'Siswa', 'pegawai' => 'Pegawai'])
                ->required(),
            Forms\Components\FileUpload::make('front_image')
                ->label('Background Depan')
                ->image()->directory('card_templates/front')->maxSize(2048),
            Forms\Components\FileUpload::make('back_image')
                ->label('Background Belakang')
                ->image()->directory('card_templates/back')->maxSize(2048),
            Forms\Components\Textarea::make('custom_html')
                ->label('Custom HTML (opsional)')
                ->rows(7)
                ->placeholder('Opsional: Masukkan kode HTML custom untuk layout kartu'),
            Forms\Components\KeyValue::make('default_settings')
                ->label('Default Setting')
                ->keyLabel('Nama')
                ->valueLabel('Value')
                ->addButtonLabel('Tambah Setting')
                ->helperText('Contoh: {"kop_kartu": true, "barcode": false, "qrcode": true}')
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama Template'),
                Tables\Columns\BadgeColumn::make('type')->label('Jenis'),
                Tables\Columns\ImageColumn::make('front_image')->label('Depan')->width(80),
                Tables\Columns\ImageColumn::make('back_image')->label('Belakang')->width(80),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCardTemplates::route('/'),
            'create' => Pages\CreateCardTemplate::route('/create'),
            'edit'   => Pages\EditCardTemplate::route('/{record}/edit'),
        ];
    }
}
