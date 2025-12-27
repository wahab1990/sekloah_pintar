<?php

namespace App\Filament\Resources\LogPesanResource\Pages;

use App\Filament\Resources\LogPesanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLogPesans extends ListRecords
{
    protected static string $resource = LogPesanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
