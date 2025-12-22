<?php

namespace App\Filament\Resources\NilaiMapelResource\Pages;

use App\Filament\Resources\NilaiMapelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNilaiMapels extends ListRecords
{
    protected static string $resource = NilaiMapelResource::class;

    protected function getHeaderActions(): array
{
    return [
        Actions\CreateAction::make(),
        Actions\Action::make('laporan')
            ->label('Laporan Nilai')
            ->icon('heroicon-o-clipboard-document-list')
            ->color('info')
            ->url(static::getResource()::getUrl('laporan')),
    ];
}

}
