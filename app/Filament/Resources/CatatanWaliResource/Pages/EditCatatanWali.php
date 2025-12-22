<?php

namespace App\Filament\Resources\CatatanWaliResource\Pages;

use App\Filament\Resources\CatatanWaliResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCatatanWali extends EditRecord
{
    protected static string $resource = CatatanWaliResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
