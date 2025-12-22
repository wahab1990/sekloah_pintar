<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Setting;
use App\Models\NilaiMapel;
use App\Models\NilaiMapelTP;
use App\Models\TujuanPembelajaran;
use App\Models\Lembaga;

class NilaiController extends Controller
{
    public function index()
    {
        $guruId = session('guru_id');
        $guru = Guru::with('mapels')->find($guruId);
        if (!$guru) return back()->withErrors(['error' => 'Guru tidak ditemukan!']);

        // Semua mapel guru
        $mapels = $guru->mapels()->with(['lembaga', 'kelas'])->orderBy('nama_mapel')->get();

        // Mapel dipilih?
        $selectedMapel = null;
        if (request()->filled('mapel_id')) {
            $selectedMapel = Mapel::with(['kelas', 'lembaga'])->find(request('mapel_id'));
        }

        // Kelas List berdasarkan pivot
        $kelasList = collect();
        if ($selectedMapel) {
            $kelasList = $selectedMapel->kelas()->orderBy('nama_kelas')->get();
        }

        // Kelas dipilih
        $kelasId = request('kelas_id');

        // Lembaga
        $lembaga = $selectedMapel?->lembaga ?? Lembaga::find(session('lembaga_id'));

        // Setting tahun ajaran
        $setting = Setting::where('lembaga_id', $lembaga->id)->first();
        $tahunAjaranAktif = $setting?->tahun_ajaran_aktif_id;
        $semesterAktif = $setting?->semester_aktif ?? 1;

        // Data siswa sesuai kelas terpilih
        $siswas = collect();
        if ($selectedMapel && $kelasId) {
            $siswas = Siswa::where('kelas_id', $kelasId)
                ->where('lembaga_id', $lembaga->id)
                ->orderBy('nama')
                ->get();
        }

        // List TP sesuai mapel
        $tpList = $selectedMapel
            ? TujuanPembelajaran::where('mapel_id', $selectedMapel->id)->orderBy('kode_tp')->get()
            : collect();

        return view('guru.nilai', compact(
            'guru',
            'lembaga',
            'mapels',
            'kelasList',
            'siswas',
            'selectedMapel',
            'tahunAjaranAktif',
            'semesterAktif',
            'tpList'
        ));
    }


    public function store(Request $request)
{
    $request->validate([
        'mapel_id' => 'required|exists:mapels,id',
        'kelas_id' => 'required|exists:kelas,id',
    ]);

    $lembagaId = session('lembaga_id');
    $setting   = Setting::where('lembaga_id', $lembagaId)->first();

    $tahunAjaran = $setting?->tahun_ajaran_aktif_id;
    $semester    = $setting?->semester_aktif ?? 1;

    DB::beginTransaction();

    try {

        // ================================
        // 1️⃣ SIMPAN NILAI UTAMA
        // ================================
        foreach ($request->nilai as $siswaId => $data) {
            $nilai = intval($data['nilai'] ?? 0);

            $nilaiMapel = NilaiMapel::updateOrCreate([
                'lembaga_id'       => $lembagaId,
                'siswa_id'         => $siswaId,
                'mapel_id'         => $request->mapel_id,
                'tahun_ajaran_id'  => $tahunAjaran,
                'semester'         => $semester,
            ], [
                'nilai'    => $nilai,
                'predikat' => $this->autoPredikat($nilai),
            ]);
        }


        // ================================
        // 2️⃣ HAPUS SEMUA TP YANG TIDAK TERCEKLIS
        // ================================
        foreach ($request->nilai as $siswaId => $_) {

            $nilaiMapel = NilaiMapel::firstOrCreate([
                'lembaga_id'      => $lembagaId,
                'siswa_id'        => $siswaId,
                'mapel_id'        => $request->mapel_id,
                'tahun_ajaran_id' => $tahunAjaran,
                'semester'        => $semester,
            ]);

            $checkedTP = [];

            if ($request->has('tp')) {
                foreach ($request->tp as $tpId => $arrSiswa) {

                    // abaikan tp_id = 0 (bug)
                    if (!$tpId || $tpId == 0) continue;

                    if (array_key_exists($siswaId, $arrSiswa)) {
                        $checkedTP[] = $tpId;
                    }
                }
            }

            // hapus TP yang tidak dicentang
            NilaiMapelTP::where('nilai_mapel_id', $nilaiMapel->id)
                ->whereNotIn('tp_id', $checkedTP)
                ->delete();


            // ================================
            // 3️⃣ SIMPAN TP YANG DICENTANG
            // ================================
            foreach ($checkedTP as $tpId) {
                NilaiMapelTP::updateOrCreate([
                    'nilai_mapel_id' => $nilaiMapel->id,
                    'tp_id' => $tpId,
                ], [
                    'nilai' => 1
                ]);
            }
        }


        // ================================
        // 4️⃣ GENERATE DESKRIPSI OTOMATIS
        // ================================
        foreach ($request->nilai as $siswaId => $_) {

            $nilaiMapel = NilaiMapel::where([
                'siswa_id' => $siswaId,
                'mapel_id' => $request->mapel_id,
            ])->first();

            if (!$nilaiMapel) continue;

            $tps = NilaiMapelTP::where('nilai_mapel_id', $nilaiMapel->id)
                ->where('nilai', 1)
                ->with('tp')
                ->get();

            $nilaiMapel->update([
                'deskripsi' => $tps->count()
                    ? $tps->pluck('tp.deskripsi_tp')->implode(', ') . "."
                    : null
            ]);
        }


        DB::commit();
        return back()->with('success', '✔ Nilai & TP berhasil disimpan!');

    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withErrors(['error' => $e->getMessage()]);
    }
}


    private function autoPredikat(int $nilai): string
    {
        return $nilai >= 90 ? 'A' :
               ($nilai >= 80 ? 'B' :
               ($nilai >= 70 ? 'C' : 'D'));
    }
}
