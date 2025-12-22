<?php

namespace App\Filament\Resources\RekapAbsensiSiswaResource\Pages;

use App\Filament\Resources\RekapAbsensiSiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewRekapAbsensiSiswa extends ViewRecord
{
    protected static string $resource = RekapAbsensiSiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
