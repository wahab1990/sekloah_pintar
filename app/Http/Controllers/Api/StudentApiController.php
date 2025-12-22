<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class StudentApiController extends Controller
{
    /**
     * 📡 Ambil data siswa berdasarkan NIS
     */
    public function show(string $nis)
    {
        try {
            $siswa = Siswa::with('wali')->where('nis', $nis)->first();

            if (!$siswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siswa tidak ditemukan',
                ], 404);
            }

            // Total transaksi hari ini
            $todayTotal = $siswa->transactions()
                ->whereDate('created_at', now()->toDateString())
                ->sum('total');

            // Ambil limit dari wali (orang tua)
            $dailyLimit = $siswa->wali?->daily_limit ?? 0;

            return response()->json([
                'success' => true,
                'message' => 'Data siswa ditemukan',
                'data'    => [
                    'id'           => $siswa->id,
                    'nis'          => $siswa->nis,
                    'nama'         => $siswa->nama,
                    'kelas' => $siswa->kelas?->nama_kelas ?? '-',
                    'balance'      => (int) $siswa->saldo_tabungan,
                    'foto'         => $siswa->foto
                        ? asset('storage/' . $siswa->foto)
                        : asset('images/default-siswa.png'),
                    'daily_limit'  => (int) $dailyLimit,
                    'today_total'  => (int) $todayTotal,
                ],
            ], 200);

        } catch (\Throwable $e) {
            Log::error("StudentApiController@show error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server',
            ], 500);
        }
    }

    /**
     * 🔐 Validasi PIN siswa berdasarkan NIS
     */
    public function validatePin(Request $request, $nis)
    {
        $request->validate([
            'pin' => 'required|string|size:6',
        ]);

        try {
            $siswa = Siswa::where('nis', $nis)->first();

            if (!$siswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Siswa tidak ditemukan',
                ], 404);
            }

            if (!Hash::check($request->pin, $siswa->pin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'PIN salah',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'PIN benar',
            ], 200);

        } catch (\Throwable $e) {
            Log::error("StudentApiController@validatePin error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server',
            ], 500);
        }
    }
}
