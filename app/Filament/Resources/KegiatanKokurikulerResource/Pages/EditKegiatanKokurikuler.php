<?php

namespace App\Filament\Resources\KegiatanKokurikulerResource\Pages;

use App\Filament\Resources\KegiatanKokurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKegiatanKokurikuler extends EditRecord
{
    protected static string $resource = KegiatanKokurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
