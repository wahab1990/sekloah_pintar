<?php

namespace App\Filament\Resources\ProdukBerkasResource\Pages;

use App\Filament\Resources\ProdukBerkasResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProdukBerkas extends ListRecords
{
    protected static string $resource = ProdukBerkasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
