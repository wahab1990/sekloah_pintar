<?php

namespace App\Http\Controllers\PPDB;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\SiswaPpdb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PpdbKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $wali = Auth::guard('ppdb')->user();

        $ppdb = SiswaPpdb::where('id', $request->siswa_ppdb_id)
            ->where('wali_id', $wali->id)
            ->firstOrFail();

        $tagihans = Tagihan::where('siswa_ppdb_id', $ppdb->id)
            ->orderBy('tanggal_tagih')
            ->get();

        return view('ppdb.keuangan.index', compact('ppdb', 'tagihans'));
    }

    public function bayar(Request $request, Tagihan $tagihan)
    {
        abort_if(
            $tagihan->siswaPpdb->wali_id !== Auth::guard('ppdb')->id(),
            403
        );

        $request->validate([
            'nominal' => 'required|numeric|min:1000',
        ]);

        $sisa = $tagihan->jumlah - $tagihan->dibayar;

        if ($tagihan->tipe === 'bulanan' && $request->nominal != $sisa) {
            return back()->withErrors('Tagihan ini wajib dibayar lunas.');
        }

        if ($request->nominal > $sisa) {
            return back()->withErrors('Nominal melebihi sisa tagihan.');
        }

        $tagihan->dibayar += $request->nominal;

        if ($tagihan->dibayar >= $tagihan->jumlah) {
            $tagihan->status = 'lunas';
        } else {
            $tagihan->status = 'sebagian';
        }

        $tagihan->save();

        // Sinkron status PPDB
        $ppdb = $tagihan->siswaPpdb;

        if ($tagihan->jenis === 'ppdb_formulir' && $tagihan->status === 'lunas') {
            $ppdb->update(['status' => 'proses_verifikasi']);
        }

        if ($tagihan->jenis === 'ppdb_daftar_ulang' && $tagihan->status === 'lunas') {
            $ppdb->update(['status' => 'selesai']);
        }

        return back()->with('success', 'Pembayaran berhasil.');
    }

    /**
     * Sinkron status PPDB berdasarkan tagihan
     */
    protected function syncStatusPpdb(Tagihan $tagihan, SiswaPpdb $ppdb)
    {
        // FORMULIR PPDB
        if (
            $tagihan->jenisTagihan->nama === 'Uang Formulir PPDB' &&
            $tagihan->status === 'lunas' &&
            $ppdb->status === 'baru'
        ) {
            $ppdb->update(['status' => 'proses_verifikasi']);
        }

        // DAFTAR ULANG PPDB
        if (
            $tagihan->jenisTagihan->nama === 'Daftar Ulang PPDB' &&
            $tagihan->status === 'lunas' &&
            $ppdb->status === 'daftar_ulang'
        ) {
            $ppdb->update(['status' => 'selesai']);
        }
    }
}
