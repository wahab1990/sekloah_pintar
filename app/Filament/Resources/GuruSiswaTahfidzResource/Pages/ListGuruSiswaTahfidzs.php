<?php

namespace App\Filament\Resources\GuruSiswaTahfidzResource\Pages;

use App\Filament\Resources\GuruSiswaTahfidzResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGuruSiswaTahfidzs extends ListRecords
{
    protected static string $resource = GuruSiswaTahfidzResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
