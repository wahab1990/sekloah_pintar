<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use App\Models\CatatanPelanggaran;

class TopPelanggaran extends Widget
{
    protected static string $view = 'filament.widgets.top-pelanggaran';

    // Optional kalau mau dipakai di tempat lain
    protected static ?string $title = '10 Top Santri Melanggar';

    protected function getViewData(): array
    {
        $lembaga = Auth::user()->lembaga_id;

        $items = CatatanPelanggaran::query()
            ->join('siswas', 'siswas.id', '=', 'catatan_pelanggarans.siswa_id')
            ->selectRaw('
                catatan_pelanggarans.siswa_id as id,
                siswas.nama as nama_siswa,
                SUM(catatan_pelanggarans.poin) as total_poin
            ')
            ->when(
                $lembaga,
                fn ($q) => $q->where('siswas.lembaga_id', $lembaga)
            )
            ->groupBy('catatan_pelanggarans.siswa_id', 'siswas.nama')
            ->orderByDesc('total_poin')
            ->limit(10)
            ->get();

        return [
            'items'   => $items,
            'heading' => static::$title,
        ];
    }

    public static function canView(): bool
    {
        return true;
    }
}
