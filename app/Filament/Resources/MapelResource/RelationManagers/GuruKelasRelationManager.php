<?php

namespace App\Filament\Resources\MapelResource\RelationManagers;

use App\Models\Guru;
use App\Models\Kelas;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\RelationManagers\RelationManager;

class GuruKelasRelationManager extends RelationManager
{
    protected static string $relationship = 'guruMapelKelas';
    protected static ?string $title = 'Guru & Kelas Pengampu';

    public function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        return $form->schema([
            Forms\Components\Select::make('guru_id')
                ->label('Guru')
                ->options(
                    Guru::where('lembaga_id', $this->ownerRecord->lembaga_id)
                        ->orderBy('nama')->pluck('nama', 'id')
                )
                ->searchable()
                ->required(),

            Forms\Components\Select::make('kelas_id')
                ->label('Kelas')
                ->options(
                    Kelas::where('lembaga_id', $this->ownerRecord->lembaga_id)
                        ->orderBy('nama_kelas')->pluck('nama_kelas', 'id')
                )
                ->searchable()
                ->required(),
        ]);
    }

    public function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Guru'),

                Tables\Columns\TextColumn::make('pivot.kelas_id')
                    ->label('Kelas')
                    ->formatStateUsing(fn ($state) =>
                        Kelas::find($state)?->nama_kelas ?? '-'
                    ),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Tambah'),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ]);
    }
}
