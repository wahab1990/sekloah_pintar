<?php

namespace App\Filament\Resources\GuruResource\RelationManagers;

use App\Models\Mapel;
use App\Models\Kelas;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class MapelKelasRelationManager extends RelationManager
{
    protected static string $relationship = 'mapelKelas';
    protected static ?string $title = 'Mapel & Kelas';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('kelas_id')
                ->label('Kelas')
                ->options(
                    Kelas::where('lembaga_id', $this->ownerRecord->lembaga_id)
                        ->orderBy('nama_kelas')
                        ->pluck('nama_kelas', 'id')
                )
                ->required()
                ->searchable(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                // Nama mapel dari relasi
                Tables\Columns\TextColumn::make('nama_mapel')
                    ->label('Mapel')
                    ->sortable()
                    ->searchable(),

                // Nama kelas dari pivot
                Tables\Columns\TextColumn::make('pivot.kelas_id')
                    ->label('Kelas')
                    ->formatStateUsing(
                        fn($state) => Kelas::find($state)?->nama_kelas ?? '-'
                    ),
            ])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->label('Tambah Mapel')
                    ->recordSelect()
                    ->recordSelectOptionsQuery(
                        fn ($query) =>
                            $query->where('lembaga_id', $this->ownerRecord->lembaga_id)
                                  ->orderBy('nama_mapel')
                    ),
            ])
            ->actions([
                Tables\Actions\DetachAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DetachBulkAction::make()->label('Hapus Terpilih'),
            ]);
    }
}
