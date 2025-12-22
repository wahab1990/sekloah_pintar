<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KantinDashboardController extends Controller
{
    public function index()
    {
        $staff = Auth::guard('kantin')->user();
        $role  = $staff->jabatan ?? 'kasir';

        $today      = Carbon::today();
        $startMonth = Carbon::now()->startOfMonth();
        $startYear  = Carbon::now()->startOfYear();

        // === Filter kantin_id kalau ada ===
        $canteenId = $staff->canteen_id ?? null;

        // === Ringkasan ===
        $todaySales = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->whereDate('created_at', $today)
            ->sum('total');

        $todayCount = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->whereDate('created_at', $today)
            ->count();

        $monthSales = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->where('created_at', '>=', $startMonth)
            ->sum('total');

        $monthCount = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->where('created_at', '>=', $startMonth)
            ->count();

        // === Produk Terlaris (Top 5) ===
        $bestProducts = Product::select('products.id','products.name','products.image')
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->when($canteenId, fn($q) => $q->where('transactions.canteen_id', $canteenId))
            ->selectRaw('SUM(transaction_items.quantity) as total_sold')
            ->groupBy('products.id','products.name','products.image')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // === Grafik Harian (7 hari terakhir) ===
        $daily = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->pluck('total', 'tanggal');

        $dailyLabels = [];
        $dailyData   = [];
        foreach (Carbon::now()->subDays(6)->daysUntil(Carbon::now()) as $date) {
            $tgl = $date->toDateString();
            $dailyLabels[] = $date->format('d M');
            $dailyData[]   = $daily[$tgl] ?? 0;
        }

        // === Grafik Mingguan (bulan berjalan) ===
        $weekly = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->select(DB::raw('YEARWEEK(created_at,1) as week'), DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', $startMonth)
            ->groupBy('week')
            ->orderBy('week')
            ->pluck('total', 'week');

        $weeklyLabels = [];
        $weeklyData   = [];
        foreach ($weekly as $week => $total) {
            $weeklyLabels[] = "Minggu " . $week;
            $weeklyData[]   = $total;
        }

        // === Grafik Bulanan (tahun berjalan) ===
        $monthly = Transaction::when($canteenId, fn($q) => $q->where('canteen_id', $canteenId))
            ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', $startYear)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $monthlyLabels = [];
        $monthlyData   = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyLabels[] = Carbon::create()->month($m)->format('M');
            $monthlyData[]   = $monthly[$m] ?? 0;
        }

        return view('canteen.dashboard', compact(
            'staff',
            'role',
            'todaySales',
            'todayCount',
            'monthSales',
            'monthCount',
            'bestProducts',
            'dailyLabels',
            'dailyData',
            'weeklyLabels',
            'weeklyData',
            'monthlyLabels',
            'monthlyData'
        ));
    }
}
