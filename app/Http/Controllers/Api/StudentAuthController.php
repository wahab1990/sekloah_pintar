<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class StudentAuthController extends Controller
{
    /**
     * Login siswa menggunakan NIS & Password
     */
    public function login(Request $request)
    {
        // ✅ Validasi input
        $request->validate([
            'nis' => 'required|string',
            'password' => 'required|string|min:4',
        ]);

        // ✅ Cari siswa berdasarkan NIS
        $student = Siswa::where('nis', trim($request->nis))->first();

        // ✅ Cek apakah siswa ada dan password sesuai
        if (!$student || !Hash::check($request->password, $student->password)) {
            return response()->json([
                'success' => false,
                'message' => 'NIS atau Password salah',
            ], 401);
        }

        // ✅ Hapus token lama agar tidak numpuk
        $student->tokens()->delete();

        // ✅ Generate token sanctum baru
        $token = $student->createToken('student-token')->plainTextToken;

        // ✅ Return response sukses
        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'token'   => $token,
            'data'    => [
                'id'      => $student->id,
                'nis'     => $student->nis,
                'nama'    => $student->nama,
                'kelas'   => $student->kelas,
                'balance' => $student->balance,
                'foto'    => $student->foto ? asset('storage/' . $student->foto) : null,
            ],
        ], 200);
    }
}
