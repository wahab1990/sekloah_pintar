<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogPesanResource\Pages;
use App\Models\LogPesan;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LogPesanResource extends Resource
{
    protected static ?string $model = LogPesan::class;

    protected static ?string $navigationGroup = 'Autopilot';
    protected static ?string $navigationLabel = 'Log Pesan';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pelanggan.nama')->label('Pelanggan'),
                Tables\Columns\TextColumn::make('channel')->badge(),
                Tables\Columns\TextColumn::make('tujuan')->copyable(),
                Tables\Columns\TextColumn::make('kode_template')->badge(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i'),
            ])
            ->defaultSort('id','desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLogPesans::route('/'),
        ];
    }
}
