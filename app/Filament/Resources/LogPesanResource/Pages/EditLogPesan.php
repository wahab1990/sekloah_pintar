<?php

namespace App\Filament\Resources\LogPesanResource\Pages;

use App\Filament\Resources\LogPesanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLogPesan extends EditRecord
{
    protected static string $resource = LogPesanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
