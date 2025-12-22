<?php

namespace App\Filament\Resources\NilaiKokurikulerResource\Pages;

use App\Filament\Resources\NilaiKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNilaiKokurikulers extends ListRecords
{
    protected static string $resource = NilaiKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
