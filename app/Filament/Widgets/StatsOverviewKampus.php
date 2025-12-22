<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\KasTransaksi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StatsOverviewKampus extends BaseWidget
{
    protected static ?int $sort = -1; // tampil paling atas

    protected function getStats(): array
    {
        $lembaga = Auth::user()->lembaga_id;
        $today = Carbon::today();
        $month = Carbon::now();

        $penerimaanHariIni = KasTransaksi::where('tipe', 'masuk')
            ->whereDate('tanggal', $today)
            ->when($lembaga, fn($q) => $q->where('lembaga_id', $lembaga))
            ->sum('nominal');

        $pengeluaranHariIni = KasTransaksi::where('tipe', 'keluar')
            ->whereDate('tanggal', $today)
            ->when($lembaga, fn($q) => $q->where('lembaga_id', $lembaga))
            ->sum('nominal');

        $penerimaanBulanIni = KasTransaksi::where('tipe', 'masuk')
            ->whereMonth('tanggal', $month->month)
            ->whereYear('tanggal', $month->year)
            ->when($lembaga, fn($q) => $q->where('lembaga_id', $lembaga))
            ->sum('nominal');

        $pengeluaranBulanIni = KasTransaksi::where('tipe', 'keluar')
            ->whereMonth('tanggal', $month->month)
            ->whereYear('tanggal', $month->year)
            ->when($lembaga, fn($q) => $q->where('lembaga_id', $lembaga))
            ->sum('nominal');

        return [
            Stat::make('Guru Aktif',
                Guru::where('status', 'aktif')
                    ->when($lembaga, fn ($q) => $q->where('lembaga_id', $lembaga))
                    ->count()
            )->icon('heroicon-o-user-group'),

            Stat::make('Siswa Aktif',
                Siswa::where('status', 'aktif')
                    ->when($lembaga, fn ($q) => $q->where('lembaga_id', $lembaga))
                    ->count()
            )->icon('heroicon-o-academic-cap'),

            Stat::make('Penerimaan Hari Ini',
                "Rp " . number_format($penerimaanHariIni)
            )
                ->color('success')
                ->icon('heroicon-o-arrow-up-circle'),

            Stat::make('Pengeluaran Hari Ini',
                "Rp " . number_format($pengeluaranHariIni)
            )
                ->color('danger')
                ->icon('heroicon-o-arrow-down-circle'),

            Stat::make('Penerimaan Bulan Ini',
                "Rp " . number_format($penerimaanBulanIni)
            )
                ->color('success')
                ->icon('heroicon-o-chart-bar'),

            Stat::make('Pengeluaran Bulan Ini',
                "Rp " . number_format($pengeluaranBulanIni)
            )
                ->color('danger')
                ->icon('heroicon-o-chart-bar'),
        ];
    }
}
