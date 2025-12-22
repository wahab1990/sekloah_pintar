<?php

namespace App\Filament\Resources\FrontpageGalleryResource\Pages;

use App\Filament\Resources\FrontpageGalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFrontpageGalleries extends ListRecords
{
    protected static string $resource = FrontpageGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
