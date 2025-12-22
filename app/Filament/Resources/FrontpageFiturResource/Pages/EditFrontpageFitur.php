<?php

namespace App\Filament\Resources\FrontpageFiturResource\Pages;

use App\Filament\Resources\FrontpageFiturResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrontpageFitur extends EditRecord
{
    protected static string $resource = FrontpageFiturResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
