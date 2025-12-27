<?php

namespace App\Filament\Resources\TiketResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;

class BalasanRelationManager extends RelationManager
{
    protected static string $relationship = 'balasan';
    protected static ?string $title = 'Percakapan';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('pesan')->required()->rows(4),
            Forms\Components\Hidden::make('pengirim')->default('admin'),
            Forms\Components\Hidden::make('user_id')->default(fn() => auth()->id()),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pengirim')->badge(),
                Tables\Columns\TextColumn::make('pesan')->wrap(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i'),
            ]);
    }
}
