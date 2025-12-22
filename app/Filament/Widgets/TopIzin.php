<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\IzinKeluarSiswa;
use Illuminate\Support\Facades\Auth;

class TopIzin extends Widget
{
    protected static string $view = 'filament.widgets.top-izin';
    protected static ?string $title = '10 Top Santri Izin Keluar Terbanyak';

    protected function getViewData(): array
    {
        $lembaga = Auth::user()->lembaga_id;

        $items = IzinKeluarSiswa::query()
            ->join('siswas', 'siswas.id', '=', 'izin_keluar_siswas.siswa_id')
            ->selectRaw('
                izin_keluar_siswas.siswa_id as id,
                siswas.nama as nama_siswa,
                COUNT(*) as total_izin
            ')
            ->when(
                $lembaga,
                fn($q) => $q->where('siswas.lembaga_id', $lembaga)
            )
            ->groupBy('izin_keluar_siswas.siswa_id', 'siswas.nama')
            ->orderByDesc('total_izin')
            ->limit(10)
            ->get();

        return [
            'heading' => static::$title,
            'items' => $items,
        ];
    }
}
