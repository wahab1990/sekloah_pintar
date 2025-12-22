<?php

namespace App\Filament\Resources\FrontpageResource\Pages;

use App\Filament\Resources\FrontpageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrontpage extends EditRecord
{
    protected static string $resource = FrontpageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
