<?php

namespace App\Filament\Resources\FrontpageUnitResource\Pages;

use App\Filament\Resources\FrontpageUnitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrontpageUnits extends ListRecords
{
    protected static string $resource = FrontpageUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
