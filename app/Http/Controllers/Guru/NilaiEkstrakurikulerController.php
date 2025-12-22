<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Ekstrakurikuler;
use App\Models\Siswa;
use App\Models\Setting;
use App\Models\NilaiEkstrakurikuler;
use App\Models\Lembaga;

class NilaiEkstrakurikulerController extends Controller
{
    /** 📄 Halaman Input Nilai Ekskul */
    public function index()
    {
        $guru = Auth::guard('guru')->user();
        if (!$guru) {
            return redirect()->route('guru.login')
                ->withErrors(['login' => 'Sesi Anda berakhir, silakan login kembali.']);
        }

        // 🔹 Ekskul di mana guru pembina utama ATAU pembina tambahan
        $ekskuls = Ekstrakurikuler::where('guru_id', $guru->id)
            ->orWhereHas('gurus', fn($q) => $q->where('guru_id', $guru->id))
            ->with('lembaga', 'kelas')
            ->orderBy('nama')
            ->get();

        if ($ekskuls->isEmpty()) {
            return back()->withErrors(['error' => 'Anda belum ditugaskan sebagai pembina ekskul mana pun.']);
        }

        // Ekstrakurikuler yang dipilih
        $selectedEkskul = request('ekskul_id')
            ? $ekskuls->firstWhere('id', request('ekskul_id'))
            : $ekskuls->first();

        if (!$selectedEkskul) {
            return back()->withErrors(['error' => 'Ekstrakurikuler tidak ditemukan.']);
        }

        $lembagaId = $selectedEkskul->lembaga_id;
        $lembaga = Lembaga::find($lembagaId);

        // 🧒 Ambil siswa berdasarkan kelas ekskul (lebih spesifik)
        $siswas = Siswa::where('lembaga_id', $lembagaId)
            ->when($selectedEkskul->kelas_id, fn($q) =>
                $q->where('kelas_id', $selectedEkskul->kelas_id)
            )
            ->orderBy('nama')
            ->get();

        // Tahun ajaran aktif
        $setting = Setting::where('lembaga_id', $lembagaId)->first();
        $tahunAjaran = $setting?->tahun_ajaran_aktif_id;
        $semester = $setting?->semester_aktif ?? 1;

        return view('guru.nilai_ekskul', [
            'guru'         => $guru,
            'lembaga'      => $lembaga,
            'ekskuls'      => $ekskuls,
            'selectedEkskul' => $selectedEkskul,
            'siswas'       => $siswas,
            'tahunAjaran'  => $tahunAjaran,
            'semester'     => $semester,
        ]);
    }


    /** 💾 Simpan Nilai Ekskul */
    public function store(Request $request)
    {
        $request->validate([
            'ekskul_id' => 'required|exists:ekstrakurikulers,id',
            'nilai'     => 'required|array',
        ]);

        $guru = Auth::guard('guru')->user();
        if (!$guru) return redirect()->route('guru.login');

        $ekskul = Ekstrakurikuler::findOrFail($request->ekskul_id);
        $lembagaId = $ekskul->lembaga_id;

        $setting = Setting::where('lembaga_id', $lembagaId)->first();
        $tahunAjaran = $setting?->tahun_ajaran_aktif_id;
        $semester = $setting?->semester_aktif ?? 1;

        DB::beginTransaction();

        try {
            foreach ($request->nilai as $siswaId => $data) {

                if (!isset($data['nilai']) || !is_numeric($data['nilai'])) continue;

                $nilai = (int)$data['nilai'];

                NilaiEkstrakurikuler::updateOrCreate(
                    [
                        'lembaga_id'         => $lembagaId,
                        'siswa_id'           => $siswaId,
                        'ekstrakurikuler_id' => $ekskul->id,
                        'tahun_ajaran_id'    => $tahunAjaran,
                        'semester'           => $semester,
                    ],
                    [
                        'nilai'      => $nilai,
                        'predikat'   => $data['predikat'] ?? $this->autoPredikat($nilai),
                        'deskripsi'  => $data['deskripsi'] ?? $this->autoDeskripsi($nilai),
                    ]
                );
            }

            DB::commit();
            return back()->with('success', '🎉 Nilai ekstrakurikuler berhasil disimpan!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors([
                'error' => 'Gagal menyimpan nilai: ' . $e->getMessage()
            ]);
        }
    }


    /** Predikat otomatis */
    private function autoPredikat(int $nilai): string
    {
        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default      => 'D',
        };
    }

    /** Deskripsi otomatis */
    private function autoDeskripsi(int $nilai): string
    {
        return match (true) {
            $nilai >= 90 => 'Sangat aktif dan menunjukkan dedikasi tinggi.',
            $nilai >= 80 => 'Aktif dan memiliki tanggung jawab baik.',
            $nilai >= 70 => 'Cukup aktif dalam mengikuti kegiatan.',
            default      => 'Kurang aktif, perlu motivasi untuk berpartisipasi.',
        };
    }
}
