<?php

namespace App\Filament\Resources\ProdukBerkasResource\Pages;

use App\Filament\Resources\ProdukBerkasResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProdukBerkas extends EditRecord
{
    protected static string $resource = ProdukBerkasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
