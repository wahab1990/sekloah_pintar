<?php

namespace App\Filament\Resources\NilaiMapelResource\Pages;

use App\Filament\Resources\NilaiMapelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNilaiMapel extends EditRecord
{
    protected static string $resource = NilaiMapelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
