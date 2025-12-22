<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Yayasan;
use Illuminate\Http\Request;
use App\Models\Siswa;

class TopupHistoryController extends Controller
{
    public function index(Request $request)
    {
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

        // ✅ Tentukan siswa yang dipilih (URL) atau default anak pertama
        $siswa = Siswa::with('kelas')->find($request->siswa_id) ?? $daftarSiswa->first();

        // ✅ Simpan ID siswa aktif ke session
        session(['siswa_id' => $siswa->id]);

        // ✅ Ambil riwayat top up siswa tersebut
        $deposits = Deposit::where('siswa_id', $siswa->id)
            ->latest()
            ->paginate(10);

        return view('ortu.topup.history', compact('yayasan', 'deposits', 'wali', 'siswa', 'daftarSiswa'));
    }
}
