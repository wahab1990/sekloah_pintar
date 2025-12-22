<?php

namespace App\Filament\Resources\JamAbsensiResource\Pages;

use App\Filament\Resources\JamAbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJamAbsensi extends EditRecord
{
    protected static string $resource = JamAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
