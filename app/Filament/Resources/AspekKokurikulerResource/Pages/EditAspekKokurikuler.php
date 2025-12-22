<?php

namespace App\Filament\Resources\AspekKokurikulerResource\Pages;

use App\Filament\Resources\AspekKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAspekKokurikuler extends EditRecord
{
    protected static string $resource = AspekKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
