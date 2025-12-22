<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions;
use Illuminate\Support\Facades\Route;

class ViewTransaction extends ViewRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            // Actions\Action::make('print')
            //     ->label('Cetak Nota')
            //     ->icon('heroicon-o-printer')
            //     ->color('success')
            //     ->url(fn ($record) => route('transactions.print', $record), true),
        ];
    }
}
