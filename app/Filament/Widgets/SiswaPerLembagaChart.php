<?php

namespace App\Filament\Widgets;

use Filament\Widgets\BarChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiswaPerLembagaChart extends BarChartWidget
{
    protected static ?string $heading = 'Jumlah Siswa per Lembaga';
    protected static ?int $sort = 2;
    protected static ?string $pollingInterval = '60s';

    protected function getData(): array
    {
        $userLembaga = Auth::user()->lembaga_id;

        $rows = DB::table('lembagas')
            ->leftJoin('siswas', 'siswas.lembaga_id', '=', 'lembagas.id')
            ->selectRaw('
                lembagas.nama as nama_lembaga,
                COUNT(siswas.id) as total_siswa
            ')
            ->when($userLembaga, fn ($q) => 
                $q->where('lembagas.id', $userLembaga)
            )
            ->groupBy('lembagas.nama')
            ->orderByDesc('total_siswa')
            ->get();

        return [
            'labels' => $rows->pluck('nama_lembaga'),
            'datasets' => [
                [
                    'label' => 'Jumlah Siswa',
                    'data'  => $rows->pluck('total_siswa'),
                    'backgroundColor' => '#16a34a',
                    'borderColor' => '#065f46',
                    'borderWidth' => 1.5,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'ticks' => [
                        'color' => '#333',
                        'beginAtZero' => true,
                    ],
                ],
                'x' => [
                    'ticks' => [
                        'color' => '#333',
                        'maxRotation' => 0,
                        'minRotation' => 0,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => ['display' => true],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(context){
                            let v = context.raw || 0;
                            return v.toLocaleString('id-ID') + ' siswa';
                        }"
                    ],
                ],
            ],
        ];
    }
}
