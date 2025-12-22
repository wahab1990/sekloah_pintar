<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * ✅ Ambil data saldo & identitas siswa
     */
    public function balance($id)
{
    return response()->json([
        'debug_id_masuk' => $id,
        'student_ada' => Siswa::where('id', $id)->exists(),
    ]);
}


    /**
     * ✅ Topup saldo siswa
     */
    public function topup($id, Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
        ]);

        $siswa = siswa::find($id);
        if (!$siswa) {
            return response()->json([
                'success' => false,
                'message' => 'Siswa tidak ditemukan',
            ], 404);
        }

        $siswa->saldo_tabungan += $request->amount;
        $siswa->save();

        return response()->json([
            'success'     => true,
            'message'     => 'Topup berhasil',
            'new_balance' => $siswa->saldo_tabungan,
        ], 200);
    }
}
