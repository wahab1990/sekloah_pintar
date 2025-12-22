<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Announcement; // ⬅️ tambahkan ini
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('siswa')->user();

        // --- Statistik Transaksi ---
        $totalTransaksi = Transaction::where('student_id', $student->id)->count();
        $totalPengeluaran = Transaction::where('student_id', $student->id)->sum('total');

        // --- Transaksi Terakhir (5) ---
        $recentTransactions = Transaction::with('items.product')
            ->where('student_id', $student->id)
            ->latest()
            ->take(5)
            ->get();

        // --- Makanan Favorit (Top 5 berdasarkan qty) ---
        $favorites = TransactionItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_belanja')
            ->whereHas('transaction', function ($q) use ($student) {
                $q->where('student_id', $student->id);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // --- Pengumuman Terbaru (ambil 1 atau beberapa) ---
        $announcements = Announcement::where('is_active', true)
            ->orderBy('tanggal_mulai', 'desc')
            ->take(3) // bisa ambil 1 atau 3 pengumuman terbaru
            ->get();

        return view('siswa.dashboard', [
            'student'            => $student,
            'totalTransaksi'     => $totalTransaksi,
            'totalPengeluaran'   => $totalPengeluaran,
            'recentTransactions' => $recentTransactions,
            'favorites'          => $favorites,
            'announcements'      => $announcements, // ⬅️ dikirim ke view
        ]);
    }
}
