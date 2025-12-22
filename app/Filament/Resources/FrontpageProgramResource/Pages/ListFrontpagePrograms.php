<?php

namespace App\Filament\Resources\FrontpageProgramResource\Pages;

use App\Filament\Resources\FrontpageProgramResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrontpagePrograms extends ListRecords
{
    protected static string $resource = FrontpageProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
