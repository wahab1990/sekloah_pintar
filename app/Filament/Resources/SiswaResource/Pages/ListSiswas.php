<?php

namespace App\Filament\Resources\SiswaResource\Pages;

use App\Filament\Resources\SiswaResource;
use Filament\Tables\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListSiswas extends ListRecords
{
    protected static string $resource = SiswaResource::class;

    protected function getTableActions(): array
    {
        return [
            Action::make('cetak_id_card')
                ->label('Cetak ID Card')
                ->icon('heroicon-o-identification')
                ->color('success')
                ->url(fn($record) => route('siswa.idcard', ['siswa' => $record->id])) // ✅ FIX
                ->button()
                ->openUrlInNewTab(),
        ];
    }
}
