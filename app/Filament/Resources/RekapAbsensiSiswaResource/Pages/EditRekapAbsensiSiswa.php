<?php

namespace App\Filament\Resources\RekapAbsensiSiswaResource\Pages;

use App\Filament\Resources\RekapAbsensiSiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRekapAbsensiSiswa extends EditRecord
{
    protected static string $resource = RekapAbsensiSiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
