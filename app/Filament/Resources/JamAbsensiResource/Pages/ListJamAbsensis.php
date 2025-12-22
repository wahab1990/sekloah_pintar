<?php

namespace App\Filament\Resources\JamAbsensiResource\Pages;

use App\Filament\Resources\JamAbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJamAbsensis extends ListRecords
{
    protected static string $resource = JamAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
