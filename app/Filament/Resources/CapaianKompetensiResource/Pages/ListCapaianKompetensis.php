<?php

namespace App\Filament\Resources\CapaianKompetensiResource\Pages;

use App\Filament\Resources\CapaianKompetensiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCapaianKompetensis extends ListRecords
{
    protected static string $resource = CapaianKompetensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
