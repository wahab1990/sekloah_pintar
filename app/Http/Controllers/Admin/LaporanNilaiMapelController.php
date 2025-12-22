<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Yayasan;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use App\Models\NilaiSd;
use App\Models\NilaiSmp;
use App\Models\NilaiMadin;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanNilaiMapelExport;

class LaporanNilaiMapelController extends Controller
{
    /**
     * 🧾 Halaman utama laporan nilai mapel
     */
    public function index()
    {
        $yayasan = Yayasan::first();
        $lembagas = Lembaga::orderBy('nama')->get();
        $tahunAjarans = TahunAjaran::orderByDesc('id')->get();

        return view('admin.laporan.nilai-mapel', compact('yayasan', 'lembagas', 'tahunAjarans'));
    }

    /**
     * 📊 Menampilkan hasil laporan dalam tabel (preview)
     */
    public function tampil(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'required|exists:lembagas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $yayasan = Yayasan::first();
        $lembaga = Lembaga::findOrFail($request->lembaga_id);
        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);

        $model = match (strtolower($lembaga->jenis)) {
            'madin' => NilaiMadin::class,
            'smp'   => NilaiSmp::class,
            default => NilaiSd::class,
        };

        $data = $model::with(['siswa', 'mapel', 'tahunAjaran'])
            ->whereHas('siswa', fn($q) => $q->where('lembaga_id', $lembaga->id))
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->orderBy('siswa_id')
            ->get();

        return view('admin.laporan.hasil-nilai-mapel', compact('data', 'yayasan', 'lembaga', 'tahunAjaran'));
    }

    /**
     * 🧾 Cetak laporan nilai mapel ke PDF
     */
    public function cetakPdf(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'required|exists:lembagas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $yayasan = Yayasan::first();
        $lembaga = Lembaga::findOrFail($request->lembaga_id);
        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);

        // Pilih model berdasarkan jenis lembaga
        $model = match (strtolower($lembaga->jenis)) {
            'madin' => NilaiMadin::class,
            'smp'   => NilaiSmp::class,
            default => NilaiSd::class,
        };

        $data = $model::with(['siswa', 'mapel', 'tahunAjaran'])
            ->whereHas('siswa', fn($q) => $q->where('lembaga_id', $lembaga->id))
            ->where('tahun_ajaran_id', $tahunAjaran->id)
            ->orderBy('siswa_id')
            ->get();

        // Gunakan Blade laporan yang tadi kamu buat
        $pdf = Pdf::loadView('exports.laporan-nilai-mapel', compact('data', 'yayasan', 'lembaga', 'tahunAjaran'))
            ->setPaper('a4', 'landscape');

        $namaFile = 'Laporan_Nilai_Mapel_' . str_replace(' ', '_', $lembaga->nama) . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * 📥 Ekspor laporan nilai mapel ke Excel
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'lembaga_id' => 'required|exists:lembagas,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $lembaga = Lembaga::findOrFail($request->lembaga_id);
        $tahunAjaran = TahunAjaran::findOrFail($request->tahun_ajaran_id);

        $namaFile = 'Laporan_Nilai_Mapel_' . str_replace(' ', '_', $lembaga->nama) . '.xlsx';

        return Excel::download(new LaporanNilaiMapelExport($lembaga->id, $tahunAjaran->id), $namaFile);
    }
}
