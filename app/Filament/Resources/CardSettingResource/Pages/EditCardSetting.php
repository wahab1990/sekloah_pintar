<?php

namespace App\Filament\Resources\CardSettingResource\Pages;

use App\Filament\Resources\CardSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCardSetting extends EditRecord
{
    protected static string $resource = CardSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
