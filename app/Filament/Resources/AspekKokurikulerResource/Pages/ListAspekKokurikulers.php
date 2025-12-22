<?php

namespace App\Filament\Resources\AspekKokurikulerResource\Pages;

use App\Filament\Resources\AspekKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAspekKokurikulers extends ListRecords
{
    protected static string $resource = AspekKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
