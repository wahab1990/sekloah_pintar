<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Siswa;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'     => 'required|exists:siswas,id',
            'processed_by' => 'required|exists:canteen_staff,id', // lebih aman
            'total'        => 'required|numeric|min:1',
        ]);

        $siswa = Siswa::findOrFail($request->siswa_id);

        // Cek saldo
        if ($siswa->saldo_tabungan < $request->total) {
            return response()->json(['success' => false, 'message' => 'Saldo tidak cukup'], 400);
        }

        // Kurangi saldo
        $siswa->decrement('saldo_tabungan', $request->total);

        // Simpan transaksi
        $transaction = Transaction::create([
            'siswa_id'     => $siswa->id,
            'processed_by' => $request->processed_by,
            'total'        => $request->total,
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'Transaksi berhasil',
            'data'        => $transaction,
            'saldo_sisa'  => $siswa->fresh()->saldo_tabungan,
        ]);
    }

    public function history($id)
    {
        $transactions = Transaction::where('siswa_id', $id)->latest()->get();

        return response()->json([
            'siswa_id' => $id,
            'transactions' => $transactions
        ]);
    }
}
