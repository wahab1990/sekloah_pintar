<?php

namespace App\Filament\Resources\DeskripsiKokurikulerResource\Pages;

use App\Filament\Resources\DeskripsiKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDeskripsiKokurikulers extends ListRecords
{
    protected static string $resource = DeskripsiKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
