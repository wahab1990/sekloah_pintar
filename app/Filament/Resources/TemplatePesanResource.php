<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TemplatePesanResource\Pages;
use App\Models\TemplatePesan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TemplatePesanResource extends Resource
{
    protected static ?string $model = TemplatePesan::class;

    protected static ?string $navigationGroup = 'Autopilot';
    protected static ?string $navigationLabel = 'Template Pesan';
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('kode')->required()->unique(ignoreRecord:true),
            Forms\Components\TextInput::make('judul')->required(),
            Forms\Components\Textarea::make('isi')
                ->rows(6)
                ->helperText('{nama}, {produk}, {nomor_invoice}, {total}, {link_download}'),
            Forms\Components\Toggle::make('aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('kode')->searchable(),
            Tables\Columns\TextColumn::make('judul'),
            Tables\Columns\IconColumn::make('aktif')->boolean(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTemplatePesans::route('/'),
            'create' => Pages\CreateTemplatePesan::route('/create'),
            'edit' => Pages\EditTemplatePesan::route('/{record}/edit'),
        ];
    }
}
