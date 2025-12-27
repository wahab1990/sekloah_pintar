<?php

namespace App\Filament\Resources\ProdukVersiResource\Pages;

use App\Filament\Resources\ProdukVersiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProdukVersis extends ListRecords
{
    protected static string $resource = ProdukVersiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
