<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\IzinKeluarSiswa;
use App\Models\IzinLog;
use App\Models\Siswa;
use App\Helpers\Fonnte;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IzinController extends Controller
{
    public function index(Request $request)
    {
        $wali = auth('ortu')->user();

        // Ambil semua anak wali ini
        $daftarSiswa = Siswa::where('wali_id', $wali->id)
            ->with('kelas')
            ->get();

        if ($daftarSiswa->isEmpty()) {
            return view('ortu.izin.index', [
                'izin' => collect(),
                'daftarSiswa' => collect(),
                'siswa' => null,
            ]);
        }

        // Ambil siswa aktif dari query atau session atau default pertama
        $selectedId = $request->siswa_id ?? session('ortu_selected_siswa_id', $daftarSiswa->first()->id);
        session(['ortu_selected_siswa_id' => $selectedId]);

        // Siswa aktif
        $siswa = $daftarSiswa->firstWhere('id', $selectedId) ?? $daftarSiswa->first();

        // Ambil data izin hanya milik siswa ini
        $izin = \App\Models\IzinKeluarSiswa::where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        return view('ortu.izin.index', compact('izin', 'daftarSiswa', 'siswa'));
    }

    public function create(Request $request)
    {
        $wali = auth()->guard('ortu')->user();

        // ✅ ambil semua siswa milik wali
        $daftarSiswa = Siswa::where('wali_id', $wali->id)
            ->with('kelas')
            ->get();

        // ✅ jika tidak punya anak
        if ($daftarSiswa->isEmpty()) {
            return view('ortu.izin.create', [
                'daftarSiswa' => collect(),
                'siswa' => null, // <- variabel yang dipakai komponen
            ]);
        }

        // ✅ ambil siswa terpilih (GET atau Session atau Default anak pertama)
        $selectedId = $request->siswa_id ?? session('ortu_selected_siswa_id', $daftarSiswa->first()->id);

        // ✅ simpan pilihan ke session supaya konsisten di semua halaman ortu
        session(['ortu_selected_siswa_id' => $selectedId]);

        // ✅ cari siswa tersebut
        $siswa = $daftarSiswa->firstWhere('id', $selectedId);

        // ✅ fallback jika ID tidak valid
        if (!$siswa) {
            $siswa = $daftarSiswa->first();
            session(['ortu_selected_siswa_id' => $siswa->id]);
        }

        return view('ortu.izin.create', compact('daftarSiswa', 'siswa'));
    }

    public function store(Request $r)
    {
        try {
            $r->validate([
                'siswa_id' => 'required|exists:siswas,id',
                'alasan'   => 'required',
                'wali_penjemput' => 'required',
                'hubungan_penjemput' => 'required',
                'no_hp_penjemput' => 'nullable',
                'waktu_keluar' => 'required|date',
            ]);

            $waktuKeluar = Carbon::parse($r->waktu_keluar);

            if ($waktuKeluar->lt(now()->subMinutes(2))) {
                return back()->with('error', '⏱️ Waktu keluar harus setelah waktu sekarang.')->withInput();
            }

            $siswa = Siswa::findOrFail($r->siswa_id);

            $izin = IzinKeluarSiswa::create([
                'siswa_id'          => $siswa->id,
                'lembaga_id'        => $siswa->lembaga_id,
                'alasan'            => $r->alasan,
                'wali_penjemput'    => $r->wali_penjemput,
                'hubungan_penjemput' => $r->hubungan_penjemput,
                'no_hp_penjemput'   => $r->no_hp_penjemput,
                'waktu_keluar'      => $r->waktu_keluar,
                'status'            => 'menunggu',
            ]);

            IzinLog::create([
                'izin_id' => $izin->id,
                'event' => 'diajukan',
                'actor_role' => 'wali',
                'note' => $r->alasan,
            ]);

            $nohp = $siswa->wali ? $siswa->wali->no_hp : $siswa->no_hp;
            $kelas = $siswa->kelas ? $siswa->kelas->nama_kelas : '-';
            $tanggalKeluar = \Carbon\Carbon::parse($r->waktu_keluar)->translatedFormat('d F Y H:i');

            Fonnte::send(
                $nohp,
                "📢 *Pengajuan Izin Keluar Pesantren*\n\n" .
                    "👤 *Santri* : {$siswa->nama}\n" .
                    "🏫 *Kelas*  : {$kelas}\n" .
                    "🕒 *Waktu Keluar* : {$tanggalKeluar}\n" .
                    "👨‍👩‍👦 *Penjemput* : {$r->wali_penjemput} ({$r->hubungan_penjemput})\n\n" .
                    "⏳ Status : *Menunggu Persetujuan Pengasuh*"
            );

            return redirect()->route('ortu.izin.index')
                ->with('success', '✅ Pengajuan izin berhasil dikirim.');
        } catch (\Exception $e) {

            \Log::error('Gagal mengajukan izin', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()
                ->with('error', 'Terjadi kesalahan saat menyimpan izin, hubungi admin.')
                ->withInput();
        }
    }
}
