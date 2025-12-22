<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\AbsensiSiswa;
use App\Models\RekapAbsensiSiswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $wali = auth()->guard('ortu')->user();

        $daftarSiswa = Siswa::with(['kelas', 'lembaga'])
            ->where('wali_id', $wali->id)
            ->get();

        if ($daftarSiswa->isEmpty()) {
            return back()->with('error', 'Belum ada anak yang terhubung.');
        }

        $siswaId = $request->get('siswa_id', $daftarSiswa->first()->id);
        $siswa   = Siswa::with(['kelas', 'lembaga'])->findOrFail($siswaId);

        $tahunAktif = TahunAjaran::where('aktif', 1)->first();

        // ✅ Ambil rekap dari tabel rekap_absensi_siswas
        $rekap = RekapAbsensiSiswa::where('siswa_id', $siswa->id)
            ->when($tahunAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAktif->id))
            ->where('semester', $tahunAktif?->semester ?? 'ganjil')
            ->first();

        // ✅ Ambil detail absensi (opsional 60 terakhir)
        $absensis = AbsensiSiswa::with(['lembaga', 'tahunAjaran'])
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $siswa->lembaga_id)
            ->when($tahunAktif, fn($q) => $q->where('tahun_ajaran_id', $tahunAktif->id))
            ->orderByDesc('tanggal')
            ->take(60)
            ->get();

        return view('ortu.absensi.index', [
            'daftarSiswa' => $daftarSiswa,
            'siswa'       => $siswa,
            'absensis'    => $absensis,
            'tahunAktif'  => $tahunAktif,
            'rekap'       => $rekap,
        ]);
    }
}
