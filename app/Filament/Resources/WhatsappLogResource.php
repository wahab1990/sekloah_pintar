<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WhatsappLogResource\Pages;
use App\Models\WhatsappLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WhatsappLogResource extends Resource
{
    protected static ?string $model = WhatsappLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?string $navigationLabel = 'Log WhatsApp';
protected static ?int $navigationSort = 999;
    public static function form(Form $form): Form
    {
        return $form->schema([]); // tidak perlu form edit
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime(),
                Tables\Columns\TextColumn::make('target')->label('Nomor Tujuan'),
                Tables\Columns\TextColumn::make('type')->label('Jenis Pesan'),
                Tables\Columns\TextColumn::make('message')->label('Pesan')->limit(50)->tooltip(fn($record) => $record->message),
                Tables\Columns\IconColumn::make('success')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWhatsappLogs::route('/'),
        ];
    }
}
