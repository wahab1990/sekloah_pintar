<?php

namespace App\Http\Controllers;

use App\Models\GajiPegawai;
use App\Models\GajiPegawaiDetail;
use Barryvdh\DomPDF\Facade\Pdf;

class SlipGajiController extends Controller
{
    public function cetak($id)
    {
        $gaji = GajiPegawai::with(['guru.lembaga', 'details'])->findOrFail($id);

        return Pdf::loadView('gaji.slip', [
            'gaji' => $gaji,
            'guru' => $gaji->guru,
            'lembaga' => $gaji->guru?->lembaga,
        ])
            ->setPaper('A4', 'portrait')
            ->stream("Slip-Gaji-{$gaji->periode}-{$gaji->guru->nama}.pdf");
    }

    public function verifikasi($id)
    {
        $gaji = GajiPegawai::with(['guru.lembaga'])->findOrFail($id);

        return view('gaji.verifikasi', [
            'gaji'  => $gaji,
            'guru'  => $gaji->guru,
            'lembaga' => $gaji->guru?->lembaga,
        ]);
    }
    public function verifikasiTtd($lembagaId)
    {
        $lembaga = \App\Models\Lembaga::findOrFail($lembagaId);

        return view('gaji.verifikasi-ttd', [
            'lembaga' => $lembaga,
        ]);
    }
}
