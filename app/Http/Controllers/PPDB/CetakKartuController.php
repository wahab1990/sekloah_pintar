<?php

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\SiswaPpdb;
use Barryvdh\DomPDF\Facade\Pdf;

class CetakKartuController extends Controller
{
    public function kartu($id)
    {
        $siswa = SiswaPpdb::with(['wali', 'lembaga'])->findOrFail($id);
        $yayasan = \App\Models\Yayasan::first();

        $pdf = Pdf::loadView('ppdb.cetak.kartu', compact('siswa', 'yayasan'))
                ->setPaper('A6', 'landscape'); // Ukuran kartu

        return $pdf->stream("Kartu_PPDB_{$siswa->kode_pendaftaran}.pdf");
    }
    public function show($id)
{
    $siswa = SiswaPpdb::with('wali','lembaga')->findOrFail($id);

    return view('ppdb.siswa.show', compact('siswa'));
}

}
