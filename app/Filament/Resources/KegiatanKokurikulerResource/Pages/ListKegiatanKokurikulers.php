<?php

namespace App\Filament\Resources\KegiatanKokurikulerResource\Pages;

use App\Filament\Resources\KegiatanKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKegiatanKokurikulers extends ListRecords
{
    protected static string $resource = KegiatanKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
