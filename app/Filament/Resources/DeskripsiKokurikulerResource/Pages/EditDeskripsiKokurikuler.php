<?php

namespace App\Filament\Resources\DeskripsiKokurikulerResource\Pages;

use App\Filament\Resources\DeskripsiKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeskripsiKokurikuler extends EditRecord
{
    protected static string $resource = DeskripsiKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
