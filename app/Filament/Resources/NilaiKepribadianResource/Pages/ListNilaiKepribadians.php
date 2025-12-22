<?php

namespace App\Filament\Resources\NilaiKepribadianResource\Pages;

use App\Filament\Resources\NilaiKepribadianResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNilaiKepribadians extends ListRecords
{
    protected static string $resource = NilaiKepribadianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
