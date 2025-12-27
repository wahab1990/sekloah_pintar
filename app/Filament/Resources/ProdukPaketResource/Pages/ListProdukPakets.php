<?php

namespace App\Filament\Resources\ProdukPaketResource\Pages;

use App\Filament\Resources\ProdukPaketResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProdukPakets extends ListRecords
{
    protected static string $resource = ProdukPaketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
