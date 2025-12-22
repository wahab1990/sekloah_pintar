<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentDepositController extends Controller
{
    public function index()
{
    $student = Auth::guard('siswa')->user();

    // --- Deposit masuk ---
    $deposits = \App\Models\Deposit::select('id', 'amount', 'keterangan', 'created_at')
        ->where('student_id', $student->id)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($d) {
            return [
                'id'         => 'DEP-' . $d->id,
                'type'       => 'deposit',
                'keterangan' => $d->keterangan ?? 'Deposit',
                'amount'     => $d->amount,
                'created_at' => $d->created_at,
            ];
        });

    // --- Withdraw (penarikan tunai) ---
    $withdraws = \App\Models\Withdraw::select('id', 'amount', 'keterangan', 'created_at')
        ->where('student_id', $student->id)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($w) {
            return [
                'id'         => 'WD-' . $w->id,
                'type'       => 'withdraw',
                'keterangan' => $w->keterangan ?? 'Penarikan Tunai',
                'amount'     => -1 * abs($w->amount), // selalu keluar
                'created_at' => $w->created_at,
            ];
        });

    // --- Transaksi kantin ---
    $transactions = \App\Models\Transaction::select('id', 'total', 'created_at')
        ->where('student_id', $student->id)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($t) {
            return [
                'id'         => 'TRX-' . $t->id,
                'type'       => 'kantin',
                'keterangan' => 'Pembelian Kantin',
                'amount'     => -1 * $t->total,
                'created_at' => $t->created_at,
            ];
        });

    // --- Gabungkan semua history ---
    $historyCollection = collect()
        ->merge($deposits)
        ->merge($withdraws)
        ->merge($transactions)
        ->sortByDesc('created_at');

    // --- Manual pagination ---
    $perPage = 10;
    $currentPage = request()->get('page', 1);
    $pagedData = $historyCollection->slice(($currentPage - 1) * $perPage, $perPage)->values();

    $history = new \Illuminate\Pagination\LengthAwarePaginator(
        $pagedData,
        $historyCollection->count(),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );

    // --- Hitung saldo akhir ---
    $saldoDeposit  = \App\Models\Deposit::where('student_id', $student->id)->sum('amount');
    $saldoWithdraw = \App\Models\Withdraw::where('student_id', $student->id)->sum('amount');
    $saldoKantin   = \App\Models\Transaction::where('student_id', $student->id)->sum('total');

    $saldo = $saldoDeposit - $saldoWithdraw - $saldoKantin;

    return view('siswa.wallet.history', compact('history', 'saldo'));
}


    public function show($id)
    {
        $student = Auth::guard('siswa')->user();

        $deposit = Deposit::with('depositor')
            ->where('student_id', $student->id)
            ->findOrFail($id);

        return view('siswa.deposits.show', compact('deposit'));
    }
}
