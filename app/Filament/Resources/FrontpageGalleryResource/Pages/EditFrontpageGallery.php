<?php

namespace App\Filament\Resources\FrontpageGalleryResource\Pages;

use App\Filament\Resources\FrontpageGalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFrontpageGallery extends EditRecord
{
    protected static string $resource = FrontpageGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
