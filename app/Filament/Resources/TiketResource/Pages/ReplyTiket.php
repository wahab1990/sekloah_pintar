<?php

namespace App\Filament\Resources\TiketResource\Pages;

use App\Filament\Resources\TiketResource;
use App\Models\Tiket;
use App\Models\TiketBalasan;
use Filament\Resources\Pages\Page;

class ReplyTiket extends Page
{
    protected static string $resource = TiketResource::class;

    protected static string $view =
    'filament.resources.tiket-resource.pages.reply-tiket';

    public Tiket $tiket;
    public string $pesan = '';

    public function mount(int $record): void
    {
        $this->tiket = Tiket::findOrFail($record);
    }

    public function kirim(): void
    {
        if ($this->pesan === '') return;

        \App\Models\TiketBalasan::create([
            'tiket_id' => $this->tiket->id,
            'user_id'  => auth()->id(),
            'pengirim' => 'admin',
            'pesan'    => $this->pesan,
        ]);

        $this->pesan = '';

        // 🔥 trigger auto scroll
        $this->dispatch('scroll-to-bottom');
    }

    protected function getViewData(): array
    {
        return [
            'tiket'   => $this->tiket,
            'balasan' => $this->tiket->balasan()->latest()->get(),
        ];
    }
}
