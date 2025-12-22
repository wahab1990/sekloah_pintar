<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{
    Guru,
    Lembaga,
    Siswa,
    Mapel,
    NilaiMapel,
    NilaiKokurikuler,
    NilaiEkstrakurikuler,
    Setting,
    TahunAjaran
};

class DashboardController extends Controller
{
    /**
     * 🏫 Dashboard Gabungan untuk Semua Peran Guru
     * (Guru Mapel, Wali Kelas, dan Guru Ekskul)
     */
    public function index()
    {
        // 🔐 Ambil data guru login
        $guru = Auth::guard('guru')->user() ?? Guru::find(session('guru_id'));
        if (!$guru) {
            return redirect()->route('guru.login')->withErrors([
                'login' => 'Sesi Anda telah berakhir, silakan login kembali.',
            ]);
        }

        // 🏫 Ambil lembaga & tahun ajaran aktif
        $lembaga = $guru->lembaga;
        $setting = Setting::where('lembaga_id', $lembaga->id)
            ->with('tahunAjaranAktif')
            ->first();

        $tahunAjaranAktif = $setting?->tahunAjaranAktif;
        $tahunAjaranId    = $tahunAjaranAktif?->id;
        $semesterAktif    = $setting?->semester_aktif ?? 1;

        // =========================================
        // 📊 STATISTIK DASAR
        // =========================================
        $statistik = [
            'total_siswa'        => Siswa::where('lembaga_id', $lembaga->id)->count(),
            'total_mapel'        => Mapel::where('lembaga_id', $lembaga->id)->count(),
            'kelas_wali'         => optional($guru->kelasWali)->nama_kelas ?? 'Bukan wali kelas',
            'total_nilai_mapel'  => 0,
            'total_nilai_ko'     => 0,
            'total_nilai_ekskul' => 0,
        ];

        // =========================================
        // 📘 Guru Mapel → Hitung nilai mapel valid
        // =========================================
        if ($guru->is_guru_mapel ?? false || $guru->jabatan === 'Guru Mapel') {
            $mapelIds = Mapel::where('guru_id', $guru->id)
                ->where('lembaga_id', $lembaga->id)
                ->pluck('id');

            $statistik['total_nilai_mapel'] = NilaiMapel::whereIn('mapel_id', $mapelIds)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
                ->when($semesterAktif, fn($q) => $q->where('semester', $semesterAktif))
                ->whereNotNull('nilai')
                ->count();
        }

        // =========================================
        // 🧾 Wali Kelas → Hitung nilai Ko-Kurikuler
        // =========================================
        if ($guru->is_wali_kelas ?? false || $guru->jabatan === 'Wali Kelas') {
            $kelas = $guru->kelasWali;
            if ($kelas) {
                $siswaIds = Siswa::where('kelas_id', $kelas->id)->pluck('id');
                $statistik['total_nilai_ko'] = NilaiKokurikuler::whereIn('siswa_id', $siswaIds)
                    ->where('lembaga_id', $lembaga->id)
                    ->when($tahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
                    ->when($semesterAktif, fn($q) => $q->where('semester', $semesterAktif))
                    ->count();
            }
        }

        // =========================================
        // ⭐ Guru Ekskul → Hitung nilai Ekskul
        // =========================================
        if ($guru->is_guru_ekskul ?? false || $guru->jabatan === 'Guru Ekskul') {
            $statistik['total_nilai_ekskul'] = NilaiEkstrakurikuler::where('guru_id', $guru->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaranId, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
                ->when($semesterAktif, fn($q) => $q->where('semester', $semesterAktif))
                ->count();
        }

        // =========================================
        // 🎯 Navigasi Dinamis
        // =========================================
        $navigasi = [];

        if ($guru->is_guru_mapel ?? false) {
            $navigasi[] = [
                'label' => 'Input Nilai Mapel',
                'icon'  => 'create-outline',
                'route' => route('guru.nilai'),
                'color' => 'from-blue-500 to-blue-600',
            ];
        }

        if ($guru->is_wali_kelas ?? false) {
            $navigasi[] = [
                'label' => 'Input Ko-Kurikuler',
                'icon'  => 'sparkles-outline',
                'route' => route('guru.nilai.kokurikuler'),
                'color' => 'from-indigo-500 to-indigo-600',
            ];
            $navigasi[] = [
                'label' => 'Catatan Wali',
                'icon'  => 'clipboard-outline',
                'route' => route('guru.wali'),
                'color' => 'from-green-500 to-green-600',
            ];
        }

        if ($guru->is_guru_ekskul ?? false) {
            $navigasi[] = [
                'label' => 'Input Nilai Ekskul',
                'icon'  => 'football-outline',
                'route' => route('guru.nilai.ekskul'),
                'color' => 'from-purple-500 to-pink-600',
            ];
        }

        // =========================================
        // 🧠 Return ke View
        // =========================================
        return view('guru.dashboard', [
            'guru'             => $guru,
            'lembaga'          => $lembaga,
            'statistik'        => $statistik,
            'tahunAjaranAktif' => $tahunAjaranAktif,
            'navigasi'         => $navigasi,
            'semesterAktif'    => $semesterAktif,
        ]);
    }
}
