<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use App\Models\AspekKokurikuler;
use App\Models\NilaiKokurikuler;
use App\Models\Setting;
use App\Models\Lembaga;

class NilaiKokurikulerController extends Controller
{
    public function index()
    {
        $guruId    = session('guru_id');
        $lembagaId = session('lembaga_id');
        $lembaga   = Lembaga::find($lembagaId);
        if (!$lembaga) return back()->withErrors(['error' => 'Lembaga tidak ditemukan!']);

        $siswas = Siswa::where('lembaga_id', $lembagaId)->orderBy('nama')->get();
        $aspeks = AspekKokurikuler::where('lembaga_id', $lembagaId)->orderBy('nama_aspek')->get();

        $setting = Setting::where('lembaga_id', $lembagaId)->first();
        $tahunAjaranAktif = $setting?->tahun_ajaran_aktif_id;
        $semesterAktif    = $setting?->semester_aktif ?? 1;

        return view('guru.nilai_kokurikuler', compact(
            'siswas', 'aspeks', 'lembaga', 'tahunAjaranAktif', 'semesterAktif'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nilai' => 'required|array',
        ]);

        $lembagaId = session('lembaga_id');
        $lembaga   = Lembaga::find($lembagaId);
        $setting   = Setting::where('lembaga_id', $lembagaId)->first();
        $tahunAjaran = $setting?->tahun_ajaran_aktif_id;
        $semester    = $setting?->semester_aktif ?? 1;

        DB::beginTransaction();

        try {
            foreach ($request->nilai as $siswaId => $aspekData) {
                foreach ($aspekData as $aspekId => $data) {
                    NilaiKokurikuler::updateOrCreate(
                        [
                            'lembaga_id'           => $lembagaId,
                            'tahun_ajaran_id'      => $tahunAjaran,
                            'semester'             => $semester,
                            'siswa_id'             => $siswaId,
                            'aspek_kokurikuler_id' => $aspekId,
                        ],
                        [
                            'nilai'      => $data['nilai'] ?? null,
                            'deskripsi'  => $data['deskripsi'] ?? null,
                            'updated_at' => now(),
                        ]
                    );
                }
            }

            DB::commit();
            return back()->with('success', '✅ Nilai Ko-Kurikuler berhasil disimpan!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan nilai: ' . $e->getMessage()]);
        }
    }
}
