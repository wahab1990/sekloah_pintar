<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\NilaiMapel;
use App\Models\NilaiEkstrakurikuler;
use App\Models\NilaiKokurikuler;
use App\Models\AbsensiSiswa;
use App\Models\CatatanWali;
use App\Models\Lembaga;
use App\Models\Yayasan;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DeskripsiKokurikuler;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class RaporController extends Controller
{
    public function cetakCover($id)
    {
        $siswa = Siswa::with(['kelas', 'lembaga'])->findOrFail($id);

        $setting = Setting::where('lembaga_id', $siswa->lembaga_id)->first();
        $kelas   = $siswa->kelas;

        $tahun = TahunAjaran::find($setting->tahun_ajaran_aktif_id);
        $tahunAjaran = $tahun?->nama ?? date('Y');

        // === FIX LOGO PATH ===
        $logoPath = null;

        if (!empty($setting?->logo)) {
            $possiblePath = storage_path('app/public/' . $setting->logo);
            if (file_exists($possiblePath)) {
                $logoPath = $possiblePath;
            }
        }

        $pdf = \PDF::loadView('rapor.cover', compact(
            'siswa',
            'setting',
            'kelas',
            'tahunAjaran',
            'logoPath'
        ))->setPaper('A4', 'portrait');

        return $pdf->stream('cover-rapor-' . $siswa->nisn . '.pdf');
    }

    public function cetakIdentitas($id)
    {
        $siswa = Siswa::with(['kelas', 'lembaga'])->findOrFail($id);

        $setting = \App\Models\Setting::where('lembaga_id', $siswa->lembaga_id)->first();
        $kelas = $siswa->kelas;
        $warna = $setting->warna_tema ?? "#2563eb";

        // === QR CODE ===
        $qrCode = base64_encode(
            QrCode::format('png')
                ->size(120)
                ->generate($siswa->nisn)
        );

        // === FIX PATH LOGO ===
        $logo = null;
        if (!empty($setting?->logo)) {
            $filepath = storage_path('app/public/' . $setting->logo);
            if (file_exists($filepath)) {
                $logo = $filepath; // gunakan path absolut
            }
        }

        $pdf = \PDF::loadView('rapor.identitas', [
            'siswa' => $siswa,
            'setting' => $setting,
            'kelas' => $kelas,
            'warna' => $warna,
            'qrCode' => $qrCode,
            'logo' => $logo, // kirim logo path fisik
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("identitas-{$siswa->nisn}.pdf");
    }

    public function cetak($siswa_id)
    {
        $siswa   = Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
        $lembaga = $siswa->lembaga;
        $yayasan = Yayasan::first();

        $setting = Setting::where('lembaga_id', $siswa->lembaga_id)->first();

        $tahunAjaran = TahunAjaran::find($setting?->tahun_ajaran_aktif_id)
            ?? TahunAjaran::where('aktif', 1)->latest('id')->first();

        $waliKelas = $siswa->kelas?->waliKelas;

        /* ============================================================
     * 1. Ambil semua nilai mapel
     * ============================================================ */
        $nilaiMapel = NilaiMapel::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get();

        /* ============================================================
     * 2. Normalisasi nama mapel agar pencocokan selalu akurat
     * ============================================================ */
        $normalize = function ($str) {
            return trim(preg_replace('/\s+/', ' ', strtolower($str)));
        };

        // Daftar nama mapel baku (TIDAK BOLEH ADA ENTER)
        $mapelMap = [
            'paibp' => 'PAIBP',
            'pendidikan agama islam budi pekerti' => 'PAIBP',
            'pendidikan pancasila' => 'Pendidikan Pancasila',
            'bahasa indonesia' => 'Bahasa Indonesia',
            'matematika' => 'Matematika',
            'ipas' => 'IPAS',
            'seni rupa' => 'Seni Rupa',
            'bahasa inggris' => 'Bahasa Inggris',
            'pjok' => 'PJOK',
            'bahasa madura' => 'Bahasa Madura',
            'btq' => 'BTQ',
        ];

        /* ============================================================
     * 3. Urutan Mapel
     * ============================================================ */
        $order12 = [
            'PAIBP',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Matematika',
            'Seni Rupa',
            'Bahasa Inggris',
            'PJOK',
            'Bahasa Madura',
            'BTQ',
        ];

        $order36 = [
            'PAIBP',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'IPAS',
            'Matematika',
            'Seni Rupa',
            'Bahasa Inggris',
            'PJOK',
            'Bahasa Madura',
            'BTQ',
        ];

        $kelasTingkat = intval($siswa->kelas?->tingkat ?? 0);

        $order = in_array($kelasTingkat, [1, 2]) ? $order12 : $order36;

        /* ============================================================
     * 4. Urutkan sesuai urutan mapel
     * ============================================================ */
        $nilaiMapel = $nilaiMapel->sortBy(function ($item) use ($order, $mapelMap, $normalize) {

            $name = $item->mapel?->nama_mapel;
            $norm = $normalize($name);

            // ubah ke nama baku
            $fixedName = $mapelMap[$norm] ?? $name;

            $index = array_search($fixedName, $order);

            return $index !== false ? $index : 999;
        })->values();


        /* ============================================================
     * 5. Ambil nilai lainnya (tidak berubah)
     * ============================================================ */
        $nilaiKokurikuler = NilaiKokurikuler::with('kegiatan')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get();

        $nilaiEkskul = NilaiEkstrakurikuler::with('ekskul')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get();

        $absensi = AbsensiSiswa::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->first();

        $deskripsiKokurikuler = DeskripsiKokurikuler::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->first();

        $catatan = CatatanWali::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->first();


        /* ============================================================
     * 6. Template
     * ============================================================ */
        $jenis = strtolower($lembaga->jenis ?? '');
        $template = str_contains($jenis, 'madin')
            ? 'rapor.cetak_madin'
            : 'rapor.cetak_merdeka';


        /* ============================================================
     * 7. Export PDF
     * ============================================================ */
        $pdf = Pdf::loadView($template, [
            'siswa' => $siswa,
            'lembaga' => $lembaga,
            'yayasan' => $yayasan,
            'tahunAjaran' => $tahunAjaran,
            'waliKelas' => $waliKelas,
            'nilaiMapel' => $nilaiMapel,
            'nilaiKokurikuler' => $nilaiKokurikuler,
            'nilaiEkskul' => $nilaiEkskul,
            'absensi' => $absensi,
            'catatan' => $catatan,
            'deskripsiKokurikuler' => $deskripsiKokurikuler,
            'setting' => $setting,
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Rapor_{$siswa->nama}.pdf");
    }

    public function cetakSd($siswa_id)
    {
        // 🧠 Load siswa beserta relasinya agar tidak null
        $siswa = \App\Models\Siswa::with(['kelas.guru', 'lembaga'])->findOrFail($siswa_id);

        $lembaga = $siswa->lembaga;
        $yayasan = \App\Models\Yayasan::first();

        // 🔹 Coba ambil tahun ajaran aktif dari lembaga, jika tidak ada fallback ke setting
        $tahunAjaran = null;
        if (!empty($lembaga->tahun_ajaran_aktif_id)) {
            $tahunAjaran = \App\Models\TahunAjaran::find($lembaga->tahun_ajaran_aktif_id);
        } else {
            $tahunAjaran = \App\Models\Setting::where('lembaga_id', $lembaga->id)->first()?->tahunAjaranAktif;
        }

        // 🔹 Cari wali kelas (utama: dari relasi kelas.guru)
        $waliKelas = $siswa->kelas?->guru
            ?? \App\Models\Guru::where('lembaga_id', $lembaga->id)
            ->where('is_wali_kelas', true)
            ->where('kelas_id', $siswa->kelas_id)
            ->first();

        // ==================== NILAI AKADEMIK ====================
        $nilaiMapel = \App\Models\NilaiMapel::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get();

        // ==================== KO-KURIKULER ====================
        $nilaiKokurikuler = \App\Models\NilaiKokurikuler::with('kegiatan')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get();

        // ==================== EKSTRAKURIKULER ====================
        $nilaiEkskul = \App\Models\NilaiEkstrakurikuler::with('ekskul')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->get();

        // ==================== ABSENSI ====================
        $absensi = \App\Models\AbsensiSiswa::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->first();

        // ==================== CATATAN WALI ====================
        $catatan = \App\Models\CatatanWali::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->first();

        // ==================== DESKRIPSI KO-KURIKULER ====================
        $deskripsiKokurikuler = \App\Models\DeskripsiKokurikuler::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->first();

        // ==================== GENERATE PDF ====================
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.cetak_merdeka', [
            'siswa' => $siswa,
            'lembaga' => $lembaga,
            'yayasan' => $yayasan,
            'tahunAjaran' => $tahunAjaran,
            'waliKelas' => $waliKelas,
            'nilaiMapel' => $nilaiMapel,
            'nilaiKokurikuler' => $nilaiKokurikuler,
            'nilaiEkskul' => $nilaiEkskul,
            'absensi' => $absensi,
            'catatan' => $catatan,
            'deskripsiKokurikuler' => $deskripsiKokurikuler,
        ])->setPaper('A4', 'portrait');

        // 🔹 Gunakan nama file yang aman (tanpa karakter aneh)
        $safeName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $siswa->nama);

        return $pdf->download("Rapor_SD_{$safeName}.pdf");
    }
    public function cetakSmp($siswa_id)
    {
        $siswa = \App\Models\Siswa::with(['kelas', 'lembaga'])->findOrFail($siswa_id);
        $lembaga = $siswa->lembaga;
        $yayasan = \App\Models\Yayasan::first();

        // Ambil tahun ajaran aktif dari lembaga (aman jika null)
        $tahunAjaran = null;
        if (!empty($lembaga->tahun_ajaran_aktif_id)) {
            $tahunAjaran = \App\Models\TahunAjaran::find($lembaga->tahun_ajaran_aktif_id);
        } else {
            $tahunAjaran = \App\Models\Setting::where('lembaga_id', $lembaga->id)->first()?->tahunAjaranAktif;
        }
        // ✅ Ambil wali kelas (utama dari kelas->guru, fallback ke flag is_wali_kelas)
        $waliKelas = $siswa->kelas?->guru
            ?? \App\Models\Guru::where('lembaga_id', $lembaga->id)
            ->where('is_wali_kelas', true)
            ->where('kelas_id', $siswa->kelas_id)
            ->first();

        // ✅ Nilai Akademik
        $nilaiMapel = \App\Models\NilaiMapel::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when(
                $lembaga->tahun_ajaran_aktif_id,
                fn($q) =>
                $q->where('tahun_ajaran_id', $lembaga->tahun_ajaran_aktif_id)
            )
            ->get();

        // ✅ Ko-Kurikuler (opsional, SMP bisa tetap ikut)
        $nilaiKokurikuler = \App\Models\NilaiKokurikuler::with('kegiatan')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when(
                $lembaga->tahun_ajaran_aktif_id,
                fn($q) =>
                $q->where('tahun_ajaran_id', $lembaga->tahun_ajaran_aktif_id)
            )
            ->get();

        // ✅ Ekstrakurikuler
        $nilaiEkskul = \App\Models\NilaiEkstrakurikuler::with('ekskul')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when(
                $lembaga->tahun_ajaran_aktif_id,
                fn($q) =>
                $q->where('tahun_ajaran_id', $lembaga->tahun_ajaran_aktif_id)
            )
            ->get();

        // ✅ Absensi siswa
        $absensi = \App\Models\AbsensiSiswa::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when(
                $lembaga->tahun_ajaran_aktif_id,
                fn($q) =>
                $q->where('tahun_ajaran_id', $lembaga->tahun_ajaran_aktif_id)
            )
            ->first();

        // ✅ Catatan wali kelas
        $catatan = \App\Models\CatatanWali::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when(
                $lembaga->tahun_ajaran_aktif_id,
                fn($q) =>
                $q->where('tahun_ajaran_id', $lembaga->tahun_ajaran_aktif_id)
            )
            ->first();

        // ✅ Deskripsi Ko-Kurikuler
        $deskripsiKokurikuler = \App\Models\DeskripsiKokurikuler::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when(
                $lembaga->tahun_ajaran_aktif_id,
                fn($q) =>
                $q->where('tahun_ajaran_id', $lembaga->tahun_ajaran_aktif_id)
            )
            ->first();

        // ✅ Render PDF (gunakan template yang sama seperti SD)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.cetak_merdeka', [
            'siswa' => $siswa,
            'lembaga' => $lembaga,
            'yayasan' => $yayasan,
            'tahunAjaran' => $tahunAjaran,
            'waliKelas' => $waliKelas,
            'nilaiMapel' => $nilaiMapel,
            'nilaiKokurikuler' => $nilaiKokurikuler,
            'nilaiEkskul' => $nilaiEkskul,
            'absensi' => $absensi,
            'catatan' => $catatan,
            'deskripsiKokurikuler' => $deskripsiKokurikuler,
        ])->setPaper('A4', 'portrait');

        // ✅ Gunakan nama siswa aman (tanpa karakter aneh)
        $safeName = preg_replace('/[\/\\\\:*?"<>|]/', '_', $siswa->nama);
        return $pdf->download('Rapor_SMP_' . $safeName . '.pdf');
    }
    public function cetakMadin($siswa_id)
    {
        $siswa = \App\Models\Siswa::with(['kelas.guru', 'lembaga'])->findOrFail($siswa_id);
        $lembaga = $siswa->lembaga;
        $yayasan = \App\Models\Yayasan::first();

        // ✅ Tahun ajaran aktif
        $tahunAjaran = \App\Models\TahunAjaran::where('id', 1)->first();
        // ✅ Wali kelas
        $waliKelas = $siswa->kelas?->guru
            ?? \App\Models\Guru::where('lembaga_id', $lembaga->id)
            ->where('is_wali_kelas', true)
            ->where('kelas_id', $siswa->kelas_id)
            ->first();

        // ✅ Nilai Mapel
        $nilaiMapel = \App\Models\NilaiMapel::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->orderBy('mapel_id')
            ->get();

        // ✅ Nilai Kepribadian
        $nilaiKepribadian = \App\Models\NilaiKepribadian::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->orderBy('aspek')
            ->get();


        // ✅ Absensi & Catatan
        $absensi = \App\Models\AbsensiSiswa::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        $catatan = \App\Models\CatatanWali::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->first();

        // ✅ PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.cetak_madin', [
            'siswa' => $siswa,
            'lembaga' => $lembaga,
            'yayasan' => $yayasan,
            'tahunAjaran' => $tahunAjaran,
            'waliKelas' => $waliKelas,
            'nilaiMapel' => $nilaiMapel,
            'nilaiKepribadian' => $nilaiKepribadian,

            'absensi' => $absensi,
            'catatan' => $catatan,
        ])->setPaper('A4', 'portrait');

        $safeName = preg_replace('/[\/\\\\:*?"<>|]/', '_', $siswa->nama);
        return $pdf->download("Rapor_Madin_{$safeName}.pdf");
    }
}
