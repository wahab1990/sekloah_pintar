<?php

namespace App\Exports;

use App\Models\NilaiSd;
use App\Models\NilaiSmp;
use App\Models\NilaiMadin;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanNilaiMapelExport implements FromCollection, WithHeadings
{
    protected $lembagaId;
    protected $tahunAjaranId;

    public function __construct($lembagaId, $tahunAjaranId)
    {
        $this->lembagaId = $lembagaId;
        $this->tahunAjaranId = $tahunAjaranId;
    }

    public function collection()
    {
        $lembaga = Lembaga::find($this->lembagaId);
        $model = match (strtolower($lembaga->jenis)) {
            'madin' => NilaiMadin::class,
            'smp'   => NilaiSmp::class,
            default => NilaiSd::class,
        };

        return $model::with(['siswa', 'mapel', 'tahunAjaran'])
            ->whereHas('siswa', fn($q) => $q->where('lembaga_id', $this->lembagaId))
            ->where('tahun_ajaran_id', $this->tahunAjaranId)
            ->get()
            ->map(fn($n) => [
                'Nama Siswa'      => $n->siswa->nama ?? '-',
                'Mata Pelajaran'  => $n->mapel->nama_mapel ?? '-',
                'Nilai'           => $n->pengetahuan ?? $n->nilai ?? '-',
                'Predikat'        => $n->predikat_pengetahuan ?? $n->predikat ?? '-',
                'Deskripsi'       => $n->deskripsi_pengetahuan ?? $n->deskripsi ?? '-',
                'Tahun Ajaran'    => $n->tahunAjaran->nama ?? '-',
                'Semester'        => ucfirst($n->tahunAjaran->semester ?? '-'),
            ]);
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Mata Pelajaran',
            'Nilai',
            'Predikat',
            'Deskripsi',
            'Tahun Ajaran',
            'Semester',
        ];
    }
}
