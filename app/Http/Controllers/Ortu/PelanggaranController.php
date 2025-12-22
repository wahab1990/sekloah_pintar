<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\CatatanPelanggaran;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $wali = auth('ortu')->user();

        // Ambil semua anak wali ini
        $daftarSiswa = Siswa::where('wali_id', $wali->id)
            ->with('kelas')
            ->get();

        if ($daftarSiswa->isEmpty()) {
            return view('ortu.pelanggaran.index', [
                'daftarSiswa' => collect(),
                'siswa' => null,
                'pelanggaran' => collect(),
            ]);
        }

        // ✅ Tentukan siswa aktif (dipilih user atau default anak pertama)
        $selectedId = $request->siswa_id ?? session('selected_siswa_id', $daftarSiswa->first()->id);
        session(['selected_siswa_id' => $selectedId]);

        $siswa = $daftarSiswa->firstWhere('id', $selectedId);

        // Jika ID tidak valid, fallback otomatis
        if (!$siswa) {
            $siswa = $daftarSiswa->first();
            session(['selected_siswa_id' => $siswa->id]);
        }

        // ✅ Ambil pelanggaran untuk siswa aktif
        $pelanggaran = CatatanPelanggaran::with('pelanggaran')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        return view('ortu.pelanggaran.index', compact(
            'daftarSiswa',
            'siswa',
            'pelanggaran'
        ));
    }
}
