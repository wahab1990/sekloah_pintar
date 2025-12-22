<?php

namespace App\Filament\Resources\KasbonPegawaiResource\Pages;

use App\Filament\Resources\KasbonPegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKasbonPegawai extends EditRecord
{
    protected static string $resource = KasbonPegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
