<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{AbsensiSiswa, Siswa, Setting, Guru};

class AbsensiSiswaController extends Controller
{
    public function index()
    {
        $guru = Auth::guard('guru')->user();
        $lembagaId = $guru->lembaga_id;

        $setting = Setting::where('lembaga_id', $lembagaId)->first();
        $siswas = Siswa::where('lembaga_id', $lembagaId)
            ->orderBy('nama')
            ->get();

        $existing = AbsensiSiswa::where('lembaga_id', $lembagaId)
            ->where('tahun_ajaran_id', $setting->tahun_ajaran_aktif_id)
            ->where('semester', $setting->semester_aktif)
            ->get()
            ->keyBy('siswa_id');

        return view('guru.absensi_siswa', compact('guru', 'setting', 'siswas', 'existing'));
    }

    public function store(Request $request)
    {
        $guru = Auth::guard('guru')->user();
        $setting = Setting::where('lembaga_id', $guru->lembaga_id)->first();

        foreach ($request->input('absensi', []) as $siswaId => $data) {
            AbsensiSiswa::updateOrCreate(
                [
                    'lembaga_id' => $guru->lembaga_id,
                    'tahun_ajaran_id' => $setting->tahun_ajaran_aktif_id,
                    'semester' => $setting->semester_aktif,
                    'siswa_id' => $siswaId,
                ],
                [
                    'sakit' => $data['sakit'] ?? 0,
                    'izin' => $data['izin'] ?? 0,
                    'alpha' => $data['alpha'] ?? 0,
                    'hadir' => $data['hadir'] ?? 0,
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Data absensi siswa berhasil disimpan.');
    }
}
