<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Yayasan;
use App\Models\WaliSantri;
use App\Models\Siswa;
use App\Models\Transaction;
use App\Models\Deposit;

class RiwayatController extends Controller
{
    public function index()
{
    // ✅ Ambil wali dari guard ortu
    $wali = auth()->guard('ortu')->user();

    if (!$wali) {
        return redirect()->route('ortu.login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $yayasan = Yayasan::first();

    // ✅ Ambil semua siswa milik wali ini
    $daftarSiswa = Siswa::with('kelas')
        ->where('wali_id', $wali->id)
        ->get();

    if ($daftarSiswa->isEmpty()) {
        return back()->with('error', 'Belum ada siswa yang terhubung.');
    }

    // ✅ Tentukan siswa yang aktif (dari URL atau default anak pertama)
    $siswa = Siswa::with('kelas')->find(request('siswa_id'))
        ?? $daftarSiswa->first();

    // ✅ Riwayat pembelian / transaksi kantin
    $transactions = Transaction::with(['canteen', 'items.product'])
        ->where('siswa_id', $siswa->id)
        ->latest()
        ->paginate(10, ['*'], 'transaksi_page');

    // ✅ Riwayat topup saldo
    $deposits = Deposit::where('siswa_id', $siswa->id)
        ->latest()
        ->paginate(10, ['*'], 'topup_page');

    return view('ortu.riwayat.index', compact(
        'yayasan',
        'wali',
        'siswa',
        'daftarSiswa',
        'transactions',
        'deposits'
    ));
}

}
