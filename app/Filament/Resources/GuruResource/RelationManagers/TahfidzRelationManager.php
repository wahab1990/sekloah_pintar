<?php

namespace App\Filament\Resources\GuruResource\RelationManagers;

use App\Models\Siswa;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class TahfidzRelationManager extends RelationManager
{
    protected static string $relationship = 'tahfidzSantri';
    protected static ?string $title = 'Tahfidz Santri';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('siswa_id')
                ->label('Santri')
                ->options(
                    Siswa::where('lembaga_id', $this->ownerRecord->lembaga_id)
                        ->orderBy('nama')
                        ->pluck('nama', 'id')
                )
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('tingkat_hafalan')
                ->label('Tingkat Hafalan')
                ->required(),

            Forms\Components\Textarea::make('keterangan')
                ->label('Catatan')
                ->rows(2)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Santri'),

                Tables\Columns\TextColumn::make('pivot.tingkat_hafalan')
                    ->label('Tingkat Hafalan'),

                Tables\Columns\TextColumn::make('pivot.created_at')
                    ->label('Tanggal Setor')
                    ->date(),

                Tables\Columns\TextColumn::make('pivot.keterangan')
                    ->label('Catatan'),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->label('Tambah Setoran Hafalan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DetachAction::make()
                    ->label('Hapus'),
            ]);
    }
}
