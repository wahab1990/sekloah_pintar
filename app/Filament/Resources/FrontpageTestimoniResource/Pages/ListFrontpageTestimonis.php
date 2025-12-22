<?php

namespace App\Filament\Resources\FrontpageTestimoniResource\Pages;

use App\Filament\Resources\FrontpageTestimoniResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrontpageTestimonis extends ListRecords
{
    protected static string $resource = FrontpageTestimoniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
