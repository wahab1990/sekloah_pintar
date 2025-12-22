<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\CatatanPrestasi;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        $wali = auth('ortu')->user();

        // Ambil semua anak milik wali ini
        $daftarSiswa = Siswa::where('wali_id', $wali->id)
            ->with('kelas')
            ->get();

        // Jika wali belum punya anak
        if ($daftarSiswa->isEmpty()) {
            return view('ortu.prestasi.index', [
                'prestasi' => collect(),
                'daftarSiswa' => collect(),
                'selectedSiswa' => null,
                'siswa' => null,
            ]);
        }

        // Ambil siswa aktif dari query atau session (default anak pertama)
        $selectedId = $request->siswa_id ?? session('ortu_selected_siswa_id', $daftarSiswa->first()->id);
        session(['ortu_selected_siswa_id' => $selectedId]);

        // Ambil siswa aktif
        $selectedSiswa = $daftarSiswa->firstWhere('id', $selectedId);

        // Jika tidak ditemukan, fallback ke anak pertama
        if (!$selectedSiswa) {
            $selectedSiswa = $daftarSiswa->first();
            session(['ortu_selected_siswa_id' => $selectedSiswa->id]);
        }

        // Ambil semua prestasi untuk siswa aktif
        $prestasi = CatatanPrestasi::with('prestasi')
            ->where('siswa_id', $selectedSiswa->id)
            ->latest()
            ->get();

        // ✅ kirim variabel agar komponen pilih-anak bisa mendeteksi anak aktif
        return view('ortu.prestasi.index', [
            'prestasi' => $prestasi,
            'daftarSiswa' => $daftarSiswa,
            'selectedSiswa' => $selectedSiswa,
            'siswa' => $selectedSiswa, // <— ini penting agar komponen tampil!
        ]);
    }
}
