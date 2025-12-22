<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class CanteenReportController extends Controller
{
    /**
     * Tampilkan laporan bulanan (view)
     */
    public function index(Request $request)
{
    $canteen = auth('kantin')->user();

    if (!$canteen) {
        abort(403, 'Not logged in as canteen staff');
    }

    $canteenId = $canteen->canteen_id; // FIXED 100%

    $month = $request->input('month', now()->format('Y-m'));
    $start = Carbon::parse("$month-01")->startOfMonth();
    $end   = Carbon::parse("$month-01")->endOfMonth();

    $transactions = Transaction::with(['siswa', 'staff', 'canteen'])
        ->where('canteen_id', $canteenId)   // <= FILTER FIX
        ->whereBetween('created_at', [$start, $end])
        ->orderBy('created_at')
        ->get();

    $total = $transactions->sum('total');

    $chartData = $transactions
        ->groupBy(fn ($trx) => $trx->created_at->format('d M'))
        ->map(fn ($trx) => $trx->sum('total'));

    return view('canteen.transactions.report', compact(
        'month',
        'transactions',
        'total',
        'chartData'
    ));
}

    /**
     * Export PDF laporan bulanan
     */
    public function exportPdf(Request $request)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $month = $request->input('month', now()->format('Y-m'));
        $start = Carbon::parse("$month-01")->startOfMonth();
        $end   = Carbon::parse("$month-01")->endOfMonth();

        $transactions = Transaction::with(['siswa', 'staff', 'canteen'])
            ->where('canteen_id', $canteenId)
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        $total = $transactions->sum('total');

        $pdf = Pdf::loadView('canteen.transactions.report-pdf', compact(
            'transactions',
            'month',
            'total'
        ))
            ->setPaper('A4', 'portrait');

        return $pdf->download("Laporan_Transaksi_$month.pdf");
    }

    /**
     * Export laporan harian normal PDF
     */
    public function exportDailyPdf(Request $request)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $date = $request->input('date', now()->toDateString());

        $transactions = Transaction::with(['siswa', 'staff', 'canteen'])
            ->where('canteen_id', $canteenId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at')
            ->get();

        $total = $transactions->sum('total');

        $pdf = Pdf::loadView('canteen.transactions.report-daily', compact(
            'transactions',
            'date',
            'total'
        ))
            ->setPaper('A4', 'portrait');

        return $pdf->download("Laporan_Transaksi_Harian_$date.pdf");
    }

    /**
     * Export laporan thermal 80mm
     */
    public function exportDailyThermal(Request $request)
    {
        $canteenId = auth('kantin')->user()->canteen_id;

        $date = $request->input('date', now()->toDateString());

        $transactions = Transaction::with(['siswa', 'staff', 'canteen'])
            ->where('canteen_id', $canteenId)
            ->whereDate('created_at', $date)
            ->orderBy('created_at')
            ->get();

        $total = $transactions->sum('total');

        // 80mm thermal printer width: 226.77 pt
        $pdf = Pdf::loadView('canteen.transactions.report-daily-thermal', compact(
            'transactions',
            'date',
            'total'
        ))
            ->setPaper([0, 0, 226.77, 600], 'portrait');

        return $pdf->stream("Laporan_Thermal_$date.pdf");
    }
}
