<?php

namespace App\Filament\Resources\KasTransaksiResource\Pages;

use App\Filament\Resources\KasTransaksiResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKasTransaksi extends ViewRecord
{
    protected static string $resource = KasTransaksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
