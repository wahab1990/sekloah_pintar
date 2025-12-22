<?php

namespace App\Filament\Resources\CanteenStaffResource\Pages;

use App\Filament\Resources\CanteenStaffResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCanteenStaff extends EditRecord
{
    protected static string $resource = CanteenStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
