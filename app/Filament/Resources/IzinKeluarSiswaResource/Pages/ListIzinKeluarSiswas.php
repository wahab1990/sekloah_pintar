<?php

namespace App\Filament\Resources\IzinKeluarSiswaResource\Pages;

use App\Filament\Resources\IzinKeluarSiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIzinKeluarSiswas extends ListRecords
{
    protected static string $resource = IzinKeluarSiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
