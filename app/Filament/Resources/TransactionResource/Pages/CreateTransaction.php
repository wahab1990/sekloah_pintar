<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use App\Services\WhatsappService;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaction extends CreateRecord
{
    protected static string $resource = TransactionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['processed_by'] = auth()->id();
        return $data;
    }

    protected function afterCreate(): void
    {
        $student = $this->record->student;

        // hitung total
        $total = $this->record->items->sum('subtotal');
        $this->record->update(['total' => $total]);

        // kurangi saldo siswa
        $student->balance -= $total;
        $student->save();

        // kirim notifikasi WA
        foreach ($this->record->items as $item) {
            \App\Services\WhatsappService::sendTransactionMessage(
                $student,
                $item->product->name,
                $item->subtotal
            );
        }
    }
}
