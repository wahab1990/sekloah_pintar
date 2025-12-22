<?php

namespace App\Filament\Widgets;

use Filament\Widgets\BarChartWidget;
use App\Models\Lembaga;
use App\Models\Tagihan;

class TunggakanPerLembagaChart extends BarChartWidget
{
    protected static ?string $heading = 'Tunggakan / Tagihan per Lembaga';

    // Optional: biar auto refresh
    protected static ?string $pollingInterval = '60s';

    protected function getData(): array
    {
        $rows = Tagihan::query()
            ->join('lembagas', 'lembagas.id', '=', 'tagihans.lembaga_id')
            ->selectRaw('
                lembagas.nama as nama_lembaga,
                SUM(tagihans.jumlah) as total_tagihan
                -- ^^^ GANTI "jumlah" ini kalau nama kolom nominal tagihan kamu beda
            ')
            ->groupBy('lembagas.nama')
            ->orderBy('lembagas.nama')
            ->get();

        $labels = $rows->pluck('nama_lembaga')->toArray();
        $values = $rows->pluck('total_tagihan')->map(fn ($v) => (float) $v)->toArray();

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Total Tagihan',
                    'data'  => $values,
                ],
            ],
        ];
    }
}
