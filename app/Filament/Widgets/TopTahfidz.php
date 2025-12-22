<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use App\Models\GuruSiswaTahfidz;

class TopTahfidz extends TableWidget
{
    protected static ?string $heading = '10 Top Tahfidz Terbanyak';

    protected function getTableQuery(): Builder
    {
        $lembaga = Auth::user()->lembaga_id;

        return GuruSiswaTahfidz::query()
            ->join('siswas', 'siswas.id', '=', 'guru_siswa_tahfidz.siswa_id')
            ->selectRaw('
                guru_siswa_tahfidz.siswa_id as id,
                siswas.nama as nama_siswa,
                COUNT(*) as setor
            ')
            ->when(
                $lembaga,
                fn($q) => $q->where('siswas.lembaga_id', $lembaga)
            )
            ->groupBy('guru_siswa_tahfidz.siswa_id', 'siswas.nama')
            ->orderByDesc('setor')
            ->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('nama_siswa')
                ->label('Nama Siswa')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('setor')
                ->label('Total Setoran')
                ->sortable()
                ->numeric()
                ->color('success'),
        ];
    }
}
