<?php

namespace App\Filament\Resources\CapaianKompetensiResource\Pages;

use App\Filament\Resources\CapaianKompetensiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCapaianKompetensi extends EditRecord
{
    protected static string $resource = CapaianKompetensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
