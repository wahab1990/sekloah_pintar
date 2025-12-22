<?php

namespace App\Filament\Resources\IzinKeluarSiswaResource\Pages;

use App\Filament\Resources\IzinKeluarSiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIzinKeluarSiswa extends EditRecord
{
    protected static string $resource = IzinKeluarSiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
