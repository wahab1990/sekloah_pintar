<?php

namespace App\Filament\Resources\CatatanPrestasiResource\Pages;

use App\Filament\Resources\CatatanPrestasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCatatanPrestasis extends ListRecords
{
    protected static string $resource = CatatanPrestasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
