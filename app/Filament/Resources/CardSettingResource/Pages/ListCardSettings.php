<?php

namespace App\Filament\Resources\CardSettingResource\Pages;

use App\Filament\Resources\CardSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCardSettings extends ListRecords
{
    protected static string $resource = CardSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
