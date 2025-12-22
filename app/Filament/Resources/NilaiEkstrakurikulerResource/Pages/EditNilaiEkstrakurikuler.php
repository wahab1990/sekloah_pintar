<?php

namespace App\Filament\Resources\NilaiEkstrakurikulerResource\Pages;

use App\Filament\Resources\NilaiEkstrakurikulerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNilaiEkstrakurikuler extends EditRecord
{
    protected static string $resource = NilaiEkstrakurikulerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
