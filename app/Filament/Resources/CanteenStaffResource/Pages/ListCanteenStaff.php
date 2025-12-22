<?php

namespace App\Filament\Resources\CanteenStaffResource\Pages;

use App\Filament\Resources\CanteenStaffResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCanteenStaff extends ListRecords
{
    protected static string $resource = CanteenStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
