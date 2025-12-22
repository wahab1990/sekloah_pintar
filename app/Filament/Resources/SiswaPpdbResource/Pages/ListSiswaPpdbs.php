<?php

namespace App\Filament\Resources\SiswaPpdbResource\Pages;

use App\Filament\Resources\SiswaPpdbResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSiswaPpdbs extends ListRecords
{
    protected static string $resource = SiswaPpdbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            
        ];
    }
}
