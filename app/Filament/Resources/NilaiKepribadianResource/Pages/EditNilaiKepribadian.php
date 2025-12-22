<?php

namespace App\Filament\Resources\NilaiKepribadianResource\Pages;

use App\Filament\Resources\NilaiKepribadianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNilaiKepribadian extends EditRecord
{
    protected static string $resource = NilaiKepribadianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
