<?php

namespace App\Filament\Resources\CatatanPelanggaranResource\Pages;

use App\Filament\Resources\CatatanPelanggaranResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCatatanPelanggarans extends ListRecords
{
    protected static string $resource = CatatanPelanggaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
