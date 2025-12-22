<?php

namespace App\Filament\Resources\NilaiKokurikulerResource\Pages;

use App\Filament\Resources\NilaiKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNilaiKokurikuler extends EditRecord
{
    protected static string $resource = NilaiKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
