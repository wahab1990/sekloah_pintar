<?php

namespace App\Filament\Resources\FrontpageProgramResource\Pages;

use App\Filament\Resources\FrontpageProgramResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrontpageProgram extends EditRecord
{
    protected static string $resource = FrontpageProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
