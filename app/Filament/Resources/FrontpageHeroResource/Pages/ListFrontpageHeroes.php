<?php

namespace App\Filament\Resources\FrontpageHeroResource\Pages;

use App\Filament\Resources\FrontpageHeroResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrontpageHeroes extends ListRecords
{
    protected static string $resource = FrontpageHeroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
