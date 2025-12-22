<?php

// app/Filament/Resources/GajiPegawaiResource/Pages/EditGajiPegawai.php

namespace App\Filament\Resources\GajiPegawaiResource\Pages;

use App\Filament\Resources\GajiPegawaiResource;
use Filament\Resources\Pages\EditRecord;

class EditGajiPegawai extends EditRecord
{
    protected static string $resource = GajiPegawaiResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['periode'] = sprintf('%04d-%02d', $data['tahun'], $data['bulan']);

        return $data;
    }
}
