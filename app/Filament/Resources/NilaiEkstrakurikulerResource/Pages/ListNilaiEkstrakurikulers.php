<?php

namespace App\Filament\Resources\NilaiEkstrakurikulerResource\Pages;

use App\Filament\Resources\NilaiEkstrakurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNilaiEkstrakurikulers extends ListRecords
{
    protected static string $resource = NilaiEkstrakurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
