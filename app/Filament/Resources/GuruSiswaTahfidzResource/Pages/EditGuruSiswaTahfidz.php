<?php

namespace App\Filament\Resources\GuruSiswaTahfidzResource\Pages;

use App\Filament\Resources\GuruSiswaTahfidzResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGuruSiswaTahfidz extends EditRecord
{
    protected static string $resource = GuruSiswaTahfidzResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
