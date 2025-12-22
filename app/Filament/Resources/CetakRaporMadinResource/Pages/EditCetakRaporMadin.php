<?php

namespace App\Filament\Resources\CetakRaporMadinResource\Pages;

use App\Filament\Resources\CetakRaporMadinResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCetakRaporMadin extends EditRecord
{
    protected static string $resource = CetakRaporMadinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
