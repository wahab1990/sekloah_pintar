<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;

class SiswaTransaksiController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $transaksi = Pembayaran::with('tagihan')
            ->where('user_id', $siswa->id)
            ->orderByDesc('tanggal_bayar')
            ->paginate(10);

        return view('siswa.transaksi', compact('transaksi'));
    }
    public function show($id)
    {
        $siswa = Auth::guard('siswa')->user();

        $pembayaran = Pembayaran::with('tagihan')
            ->where('user_id', $siswa->id)
            ->findOrFail($id);

        return view('siswa.transaksi-show', compact('pembayaran'));
    }
}
