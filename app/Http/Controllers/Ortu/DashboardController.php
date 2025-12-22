<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Yayasan;
use App\Models\Siswa;
use App\Models\Transaction;
use App\Models\Deposit;
use App\Models\TransactionItem;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $wali = auth('ortu')->user();
        if (!$wali) {
            return redirect()->route('ortu.login')->with('error', 'Silakan login dulu');
        }

        $yayasan = Yayasan::first();
        $wali->load('siswas.kelas');
        $daftarSiswa = $wali->siswas;


        // Jika wali belum terhubung ke siswa
        if ($daftarSiswa->isEmpty()) {
            return view('ortu.dashboard', [
                'yayasan'       => $yayasan,
                'wali'          => $wali,
                'siswa'         => null,
                'daftarSiswa'   => collect(),
                'transactions'  => collect(),
                'deposits'      => collect(),
                'favoriteItems' => collect(),
                'spendingChart' => collect(),
                'tagihanBelumLunas' => 0,
                'tagihanTerbaru'    => collect(),
                'riwayatTagihan'    => collect(),
                'totalPoin'     => 0,
                'level'         => ['-', 'bg-gray-200 text-gray-700', 'Tidak ada data'],
            ]);
        }

        // Ambil siswa aktif (dipilih atau default)
        $selectedId = request('siswa_id', session('selected_siswa_id', $daftarSiswa->first()->id));
        session(['selected_siswa_id' => $selectedId]);
        $siswa = $daftarSiswa->firstWhere('id', $selectedId);

        if (!$siswa) {
            return back()->with('error', 'Siswa tidak ditemukan.');
        }

        // ✅ HITUNG STATUS DISIPLIN (TOTAL POIN)
        $totalPoin = $siswa->total_poin ?? 0;

        if ($totalPoin < 20) {
            $level = ['Hijau', 'bg-green-100 text-green-600', 'Aman'];
        } elseif ($totalPoin < 40) {
            $level = ['Kuning', 'bg-yellow-100 text-yellow-600', 'Perlu perhatian'];
        } elseif ($totalPoin < 60) {
            $level = ['Oranye', 'bg-orange-100 text-orange-600', 'Pemanggilan wali'];
        } else {
            $level = ['Merah', 'bg-red-100 text-red-600', 'Pembinaan khusus'];
        }

        // ✅ Riwayat Pembayaran
        $riwayatTagihan = Pembayaran::with('tagihan.jenisTagihan')
            ->where('user_id', $wali->id)
            ->orderBy('tanggal_bayar', 'desc')
            ->take(5)
            ->get();

        // ✅ Riwayat Canteen
        $transactions = Transaction::with(['canteen', 'items.product'])
            ->where('siswa_id', $siswa->id)->latest()->take(5)->get();
$prestasi = \App\Models\CatatanPrestasi::where('siswa_id', $siswa->id)->latest()->take(5)->get();
        // ✅ Riwayat Top Up
        $deposits = Deposit::where('siswa_id', $siswa->id)
            ->latest()->take(5)->get();

        // ✅ Produk favorit
        $favoriteItems = TransactionItem::selectRaw('product_id, SUM(quantity) as total_qty')
            ->whereHas('transaction', fn($q) => $q->where('siswa_id', $siswa->id))
            ->groupBy('product_id')->with('product')
            ->orderByDesc('total_qty')->take(5)->get();

        // ✅ Grafik pengeluaran 7 hari
        $spendingChart = Transaction::selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->where('siswa_id', $siswa->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('tanggal')->orderBy('tanggal')->get();

        // ✅ Hitung tagihan belum lunas
        $tagihanBelumLunas = Tagihan::where('siswa_id', $siswa->id)
            ->where('status', '!=', 'lunas')
            ->sum(\DB::raw('jumlah - dibayar'));

        $tagihanTerbaru = Tagihan::where('siswa_id', $siswa->id)
            ->where('status', '!=', 'lunas')
            ->latest()->take(3)->get();

        return view('ortu.dashboard', compact(
            'yayasan',
            'wali',
            'siswa',
            'daftarSiswa',
            'transactions',
            'deposits',
            'favoriteItems',
            'spendingChart',
            'tagihanBelumLunas',
            'tagihanTerbaru',
            'riwayatTagihan',
            'totalPoin',
            'level'
        ));
    }
}
