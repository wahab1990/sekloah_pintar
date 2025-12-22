<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\AbsensiSiswa;
use App\Models\JadwalAbsensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\TahunAjaran;

class AbsensiController extends Controller
{
    public function index()
    {
        return view('absensi.scan');
    }

    public function store(Request $request)
    {
        $nis = $request->nis;
        $siswa = Siswa::where('nis', $nis)->first();

        if (!$siswa) {
            return response()->json(['status' => 'error', 'message' => '❌ Siswa tidak ditemukan!']);
        }

        // Ambil tahun ajaran aktif
        $tahunAktif = TahunAjaran::where('aktif', 1)->first();
        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd');
        $jadwal = JadwalAbsensi::where('hari', $hariIni)->first();

        $jamMasukResmi = Carbon::parse($jadwal->jam_masuk ?? '07:00:00');
        $jamPulangResmi = Carbon::parse($jadwal->jam_pulang ?? '15:30:00');
        $now = Carbon::now();
        $today = Carbon::today();

        $absensi = AbsensiSiswa::firstOrNew([
            'siswa_id' => $siswa->id,
            'tanggal'  => $today,
        ]);

        // 🏫 Isi lembaga & tahun ajaran
        $absensi->lembaga_id = $siswa->lembaga_id;
        $absensi->tahun_ajaran_id = $tahunAktif?->id;
        $absensi->semester = $tahunAktif?->semester ?? 'ganjil';

        $terlambatMenit = 0;
        $pesan = '';

        // ABSEN MASUK
        if (!$absensi->jam_masuk) {
            $terlambatMenit = $now->gt($jamMasukResmi)
                ? $now->diffInMinutes($jamMasukResmi)
                : 0;

            $absensi->jam_masuk = $now->format('H:i:s');
            $absensi->status = $terlambatMenit > 0 ? 'terlambat' : 'hadir';
            $absensi->terlambat_menit = $terlambatMenit;
            $pesan = $terlambatMenit > 0
                ? "⚠️ {$siswa->nama} terlambat {$terlambatMenit} menit."
                : "✅ {$siswa->nama} hadir tepat waktu.";
        }

        // ABSEN PULANG
        elseif (!$absensi->jam_pulang) {
            $absensi->jam_pulang = $now->format('H:i:s');
            $absensi->status = $now->lt($jamPulangResmi) ? 'pulang_awal' : 'pulang';
            $pesan = $absensi->status === 'pulang_awal'
                ? "🚪 {$siswa->nama} pulang lebih awal."
                : "🏠 {$siswa->nama} pulang tepat waktu.";
        } else {
            return response()->json(['status' => 'info', 'message' => 'ℹ️ Sudah absen masuk & pulang hari ini.']);
        }

        $absensi->save();

        return response()->json([
            'status' => 'success',
            'message' => $pesan,
            'siswa' => $siswa->nama,
            'kelas' => $siswa->kelas->nama_kelas ?? '-',
            'hari' => ucfirst($hariIni),
            'semester' => $tahunAktif?->semester ?? '-',
            'tahun_ajaran' => $tahunAktif?->nama ?? '-',
            'waktu' => $now->format('H:i'),
            'terlambat_menit' => $terlambatMenit,
        ]);
    }
}
