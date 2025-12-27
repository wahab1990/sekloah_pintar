<?php

namespace App\Filament\Resources\ProdukVersiResource\Pages;

use App\Filament\Resources\ProdukVersiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProdukVersi extends EditRecord
{
    protected static string $resource = ProdukVersiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
