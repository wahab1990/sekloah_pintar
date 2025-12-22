<?php

// app/Filament/Resources/GajiPegawaiResource/Pages/CreateGajiPegawai.php

namespace App\Filament\Resources\GajiPegawaiResource\Pages;

use App\Filament\Resources\GajiPegawaiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGajiPegawai extends CreateRecord
{
    protected static string $resource = GajiPegawaiResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // set periode secara otomatis
        $data['periode'] = sprintf('%04d-%02d', $data['tahun'], $data['bulan']);

        return $data;
    }
}
