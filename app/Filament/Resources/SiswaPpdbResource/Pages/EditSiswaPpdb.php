<?php

namespace App\Filament\Resources\SiswaPpdbResource\Pages;

use App\Filament\Resources\SiswaPpdbResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSiswaPpdb extends EditRecord
{
    protected static string $resource = SiswaPpdbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
