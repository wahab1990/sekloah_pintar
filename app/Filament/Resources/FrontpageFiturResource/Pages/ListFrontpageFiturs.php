<?php

namespace App\Filament\Resources\FrontpageFiturResource\Pages;

use App\Filament\Resources\FrontpageFiturResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrontpageFiturs extends ListRecords
{
    protected static string $resource = FrontpageFiturResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
