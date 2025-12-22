<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Setting;
use App\Models\TahunAjaran;
use App\Models\NilaiSmp;
use App\Models\NilaiMadin;
use App\Models\NilaiKokurikuler;
use Barryvdh\DomPDF\Facade\Pdf;

class RaporController extends Controller
{
    
    public function cetak(Request $request, $siswa_id)
    {
        $siswa = Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
        $setting = Setting::where('lembaga_id', $siswa->lembaga_id)->first();
        $tahun = TahunAjaran::where('aktif', true)->first();

        $jenis = $siswa->lembaga->jenis; // sd / madin / smp

        // Ambil nilai berdasarkan lembaga
        if ($jenis === 'sd') {
            $nilai = NilaiKokurikuler::where('siswa_id', $siswa->id)
                ->where('tahun_ajaran_id', $tahun->id)
                ->with('aspek')
                ->get();
            $view = 'rapor.sd';
        } elseif ($jenis === 'madin') {
            $nilai = NilaiMadin::where('siswa_id', $siswa->id)
                ->where('tahun_ajaran_id', $tahun->id)
                ->with('mapel')
                ->get();
            $view = 'rapor.madin';
        } else {
            $nilai = NilaiSmp::where('siswa_id', $siswa->id)
                ->where('tahun_ajaran_id', $tahun->id)
                ->with('mapel')
                ->get();
            $view = 'rapor.smp';
        }

        $pdf = Pdf::loadView($view, compact('siswa', 'setting', 'tahun', 'nilai'));
        $pdf->setPaper('A4', 'portrait');

        $namaFile = 'Rapor_' . str_replace(['/', '\\'], '-', $siswa->nama . '_' . $tahun->nama) . '.pdf';
        return $pdf->stream($namaFile);
    }
    public function cetakSd($siswa_id)
    {
        $siswa = \App\Models\Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
        $setting = \App\Models\Setting::where('lembaga_id', $siswa->lembaga_id)->first();
        $tahun = $setting?->tahunAjaranAktif;

        $nilai = \App\Models\NilaiKokurikuler::where('siswa_id', $siswa->id)
            ->where('tahun_ajaran_id', $tahun?->id)
            ->with('aspek')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.sd', compact('siswa', 'setting', 'tahun', 'nilai'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream("Rapor_SD_{$siswa->nama}.pdf");
    }
    // public function cetakMadin($siswa_id)
    // {
    //     $siswa = \App\Models\Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
    //     $setting = \App\Models\Setting::where('lembaga_id', $siswa->lembaga_id)->first();
    //     $tahun = $setting?->tahunAjaranAktif;

    //     $nilai = \App\Models\NilaiMadin::where('siswa_id', $siswa->id)
    //         ->where('tahun_ajaran_id', $tahun?->id)
    //         ->with('mapel')
    //         ->get();

    //     $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.madin', compact('siswa', 'setting', 'tahun', 'nilai'))
    //         ->setPaper('A4', 'portrait');

    //     return $pdf->stream("Rapor_Madin_{$siswa->nama}.pdf");
    // }
    public function cetakSmp($siswa_id)
{
    $siswa = \App\Models\Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
    $setting = \App\Models\Setting::where('lembaga_id', $siswa->lembaga_id)->first();
    $tahun = $setting?->tahunAjaranAktif;

    $nilai = \App\Models\NilaiSmp::where('siswa_id', $siswa->id)
        ->where('tahun_ajaran_id', $tahun?->id)
        ->with('mapel')
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.smp', compact('siswa', 'setting', 'tahun', 'nilai'))
        ->setPaper('A4', 'portrait');

    return $pdf->stream("Rapor_SMP_{$siswa->nama}.pdf");
}

}
