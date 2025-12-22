<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\NilaiKokurikuler;
use App\Models\CatatanWali;
use App\Models\Setting;
use App\Models\KegiatanKokurikuler;
use App\Models\AspekKokurikuler;
use App\Models\AbsensiSiswa;
use App\Models\DeskripsiKokurikuler;
use App\Models\NilaiKepribadian;

class WaliController extends Controller
{
    public function index()
    {
        $guru  = auth('guru')->user();
        $kelas = $guru?->kelasWali;

        if (! $kelas) {
            return back()->withErrors(['error' => 'Anda belum terdaftar sebagai wali kelas.']);
        }

        $siswas = Siswa::where('kelas_id', $kelas->id)
            ->orderBy('nama')
            ->get();

        $setting        = Setting::where('lembaga_id', $guru->lembaga_id)->first();
        $tahunAjaran    = $setting?->tahun_ajaran_aktif_id;
        $semesterAktif  = $setting?->semester_aktif ?? 1;
        $semesterText   = $semesterAktif == 1 ? 'Ganjil' : 'Genap';
        $jenisLembaga   = $guru->lembaga->jenis ?? 'sd';

        // =======================
        // SD / SMP
        // =======================
        $kegiatans             = collect();
        $nilaiKokurikuler      = collect();
        $deskripsiKokurikuler  = collect();

        if (in_array($jenisLembaga, ['sd', 'smp'])) {

            // Kegiatan + aspek (boleh dipakai hanya untuk tampilan / referensi)
            $kegiatans = KegiatanKokurikuler::where('lembaga_id', $guru->lembaga_id)
                ->where('tahun_ajaran_id', $tahunAjaran)
                ->where(function ($q) use ($semesterAktif, $semesterText) {
                    $q->where('semester', $semesterAktif)
                      ->orWhere('semester', $semesterText);
                })
                ->with(['aspekKokurikulers' => function ($q) use ($semesterAktif, $semesterText, $tahunAjaran, $guru) {
                    $q->where('lembaga_id', $guru->lembaga_id)
                      ->where('tahun_ajaran_id', $tahunAjaran)
                      ->where(function ($sq) use ($semesterAktif, $semesterText) {
                          $sq->where('semester', $semesterAktif)
                             ->orWhere('semester', $semesterText);
                      })
                      ->orderBy('nama_aspek');
                }])
                ->orderBy('nama_kegiatan')
                ->get();

            // Kalau masih ingin menampilkan nilai per aspek (dari sumber lain / pembina), biarkan ini:
            $nilaiKokurikuler = NilaiKokurikuler::whereIn('siswa_id', $siswas->pluck('id'))
                ->where('lembaga_id', $guru->lembaga_id)
                ->where('tahun_ajaran_id', $tahunAjaran)
                ->where(function ($q) use ($semesterAktif, $semesterText) {
                    $q->where('semester', $semesterAktif)
                      ->orWhere('semester', $semesterText);
                })
                ->get()
                // pastikan pakai kolom baru: aspek_id
                ->groupBy(fn ($n) => "{$n->siswa_id}-{$n->aspek_id}");

            // Deskripsi akhir yang akan dipakai di rapor
            $deskripsiKokurikuler = DeskripsiKokurikuler::whereIn('siswa_id', $siswas->pluck('id'))
                ->where('lembaga_id', $guru->lembaga_id)
                ->where('tahun_ajaran_id', $tahunAjaran)
                ->where(function ($q) use ($semesterAktif, $semesterText) {
                    $q->where('semester', $semesterAktif)
                      ->orWhere('semester', $semesterText);
                })
                ->get()
                ->keyBy('siswa_id');
        }

        // =======================
        // MADIN – nilai kepribadian
        // =======================
        $nilaiKepribadian = collect();
        if ($jenisLembaga === 'madin') {
            $nilaiKepribadian = NilaiKepribadian::whereIn('siswa_id', $siswas->pluck('id'))
                ->where('lembaga_id', $guru->lembaga_id)
                ->where('tahun_ajaran_id', $tahunAjaran)
                ->where(function ($q) use ($semesterAktif, $semesterText) {
                    $q->where('semester', $semesterAktif)
                      ->orWhere('semester', $semesterText);
                })
                ->get()
                ->groupBy('siswa_id');
        }

        // =======================
        // Catatan & Absensi
        // =======================
        $catatanWali = CatatanWali::whereIn('siswa_id', $siswas->pluck('id'))
            ->where('lembaga_id', $guru->lembaga_id)
            ->where('tahun_ajaran_id', $tahunAjaran)
            ->get()
            ->keyBy('siswa_id');

        $absensiSiswa = AbsensiSiswa::where('lembaga_id', $guru->lembaga_id)
            ->where('tahun_ajaran_id', $tahunAjaran)
            ->get()
            ->keyBy('siswa_id');

        return view('guru.wali_kokurikuler', [
            'guru'                 => $guru,
            'kelas'                => $kelas,
            'siswas'               => $siswas,
            'kegiatans'            => $kegiatans,
            'nilaiKokurikuler'     => $nilaiKokurikuler,
            'nilaiKepribadian'     => $nilaiKepribadian,
            'deskripsiKokurikuler' => $deskripsiKokurikuler,
            'catatanWali'          => $catatanWali,
            'absensiSiswa'         => $absensiSiswa,
            'tahunAjaran'          => $tahunAjaran,
            'semester'             => $semesterAktif,
            'semesterText'         => $semesterText,
            'jenisLembaga'         => $jenisLembaga,
        ]);
    }

    // =======================
    // 💾 Simpan Data
    // =======================
    public function store(Request $request)
    {
        $guru  = auth('guru')->user();
        $kelas = $guru?->kelasWali;

        if (! $kelas) {
            return back()->withErrors(['error' => 'Anda bukan wali kelas.']);
        }

        $setting       = Setting::where('lembaga_id', $guru->lembaga_id)->first();
        $tahunAjaran   = $setting?->tahun_ajaran_aktif_id;
        $semesterAktif = (int) ($setting?->semester_aktif ?? 1);
        $jenisLembaga  = $guru->lembaga->jenis ?? 'sd';
        $siswaIds      = $kelas->siswas()->pluck('id');

        DB::beginTransaction();

        try {
            foreach ($siswaIds as $siswaId) {

                // 🌿 MADIN – simpan kepribadian
                if ($jenisLembaga === 'madin' && isset($request->kepribadian[$siswaId])) {
                    foreach ($request->kepribadian[$siswaId] as $item) {
                        NilaiKepribadian::updateOrCreate(
                            [
                                'siswa_id'        => $siswaId,
                                'lembaga_id'      => $guru->lembaga_id,
                                'tahun_ajaran_id' => $tahunAjaran,
                                'semester'        => (int) $semesterAktif,
                                'aspek'           => $item['aspek'],
                            ],
                            [
                                'predikat'  => $item['predikat']  ?? null,
                                'deskripsi' => $item['deskripsi'] ?? null,
                            ]
                        );
                    }
                }

                // 📘 SD / SMP – SIMPEL: hanya simpan di deskripsi_kokurikulers
                if (in_array($jenisLembaga, ['sd', 'smp'])) {

                    if (!empty($request->deskripsi_kokurikuler[$siswaId])) {
                        DeskripsiKokurikuler::updateOrCreate(
                            [
                                'siswa_id'        => $siswaId,
                                'lembaga_id'      => $guru->lembaga_id,
                                'tahun_ajaran_id' => $tahunAjaran,
                                'semester'        => $this->normalizeSemester('deskripsi_kokurikulers', $semesterAktif),
                            ],
                            [
                                'deskripsi' => trim($request->deskripsi_kokurikuler[$siswaId]),
                            ]
                        );
                    }
                }

                // 🧾 Catatan wali (semua lembaga)
                $catatanInput = trim($request->catatan[$siswaId] ?? '');
                CatatanWali::updateOrCreate(
                    [
                        'siswa_id'        => $siswaId,
                        'lembaga_id'      => $guru->lembaga_id,
                        'tahun_ajaran_id' => $tahunAjaran,
                        'semester'        => (int) $semesterAktif,
                    ],
                    [
                        'catatan' => $catatanInput,
                    ]
                );

                // 🗓 Absensi
                if (isset($request->absensi[$siswaId])) {
                    AbsensiSiswa::updateOrCreate(
                        [
                            'siswa_id'        => $siswaId,
                            'lembaga_id'      => $guru->lembaga_id,
                            'tahun_ajaran_id' => $tahunAjaran,
                            'semester'        => (int) $semesterAktif,
                        ],
                        [
                            'sakit' => $request->absensi[$siswaId]['sakit'] ?? 0,
                            'izin'  => $request->absensi[$siswaId]['izin']  ?? 0,
                            'alpha' => $request->absensi[$siswaId]['alpha'] ?? 0,
                            'hadir' => $request->absensi[$siswaId]['hadir'] ?? 0,
                        ]
                    );
                }
            }

            DB::commit();
            return back()->with('success', 'Data wali kelas berhasil disimpan!');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->withErrors([
                'error' => '❌ Gagal menyimpan: ' . $e->getMessage(),
            ]);
        }
    }

    // =======================
    // 🔧 Fungsi Bantu
    // =======================
    private function normalizeSemester(string $table, int $semesterAktif): string|int
    {
        $intTables = [
            'nilai_kepribadians',
            'nilai_kokurikulers',
            'catatan_walis',
            'absensi_siswas',
        ];

        if (in_array($table, $intTables)) {
            return (int) $semesterAktif;
        }

        // Deskripsi_kokurikulers pakai teks: Ganjil / Genap
        return $semesterAktif == 1 ? 'Ganjil' : 'Genap';
    }

    private function autoPredikat(?int $nilai): ?string
    {
        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default      => 'D',
        };
    }

    private function autoDeskripsi(?int $nilai): string
    {
        return match (true) {
            $nilai >= 90 => 'Sangat aktif, disiplin, dan menjadi teladan di kelas.',
            $nilai >= 80 => 'Aktif dan memiliki tanggung jawab yang baik.',
            $nilai >= 70 => 'Cukup aktif dan antusias dalam kegiatan.',
            default      => 'Kurang aktif dan perlu bimbingan lebih lanjut.',
        };
    }
}
