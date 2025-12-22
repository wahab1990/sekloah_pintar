<?php

namespace App\Filament\Resources\CetakRaporSdResource\Pages;

use App\Filament\Resources\CetakRaporSdResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCetakRaporSd extends EditRecord
{
    protected static string $resource = CetakRaporSdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
