<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use App\Models\CatatanPrestasi;

class TopPrestasi extends TableWidget
{
    protected static ?string $heading = '10 Top Santri Berprestasi';

    protected function getTableQuery(): Builder
    {
        $lembaga = Auth::user()->lembaga_id;

        return CatatanPrestasi::query()
            ->join('siswas', 'siswas.id', '=', 'catatan_prestasis.siswa_id')
            ->selectRaw('
                catatan_prestasis.siswa_id as id,
                siswas.nama as nama_siswa,
                SUM(catatan_prestasis.poin) as skor
            ')
            ->when($lembaga, fn ($q) =>
                $q->where('siswas.lembaga_id', $lembaga)
            )
            ->groupBy('catatan_prestasis.siswa_id', 'siswas.nama')
            ->orderByDesc('skor')
            ->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('nama_siswa')
                ->label('Nama')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('skor')
                ->label('Total Poin')
                ->numeric()
                ->sortable()
                ->color('success'),
        ];
    }
}
