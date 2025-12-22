<?php

namespace App\Filament\Resources\CetakRaporSmpResource\Pages;

use App\Filament\Resources\CetakRaporSmpResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCetakRaporSmp extends EditRecord
{
    protected static string $resource = CetakRaporSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
