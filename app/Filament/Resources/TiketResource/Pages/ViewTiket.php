<?php

namespace App\Filament\Resources\TiketResource\Pages;

use App\Filament\Resources\TiketResource;
use Filament\Resources\Pages\ViewRecord;
use App\Models\TiketBalasan;

class ViewTiket extends ViewRecord
{
    protected static string $resource = TiketResource::class;

    public string $pesan = '';

    /**
     * Pakai custom blade view
     */
    protected function getView(): string
    {
        return 'filament.resources.tiket.view-tiket';
    }

    /**
     * Data yang dikirim ke view
     */
    protected function getViewData(): array
    {
        return [
            'record'  => $this->record,
            'balasan' => $this->record
                ->balasan()
                ->orderBy('created_at')
                ->get(),
        ];
    }

    /**
     * Kirim balasan admin (Livewire)
     */
    public function kirimBalasan(): void
    {
        if (trim($this->pesan) === '') {
            return;
        }

        TiketBalasan::create([
            'tiket_id' => $this->record->id,
            'user_id'  => auth()->id(),
            'pengirim' => 'admin',
            'pesan'    => $this->pesan,
        ]);

        if ($this->record->status === 'open') {
            $this->record->update(['status' => 'proses']);
        }

        $this->pesan = '';
    }

    /**
     * Hilangkan tombol edit default
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}
