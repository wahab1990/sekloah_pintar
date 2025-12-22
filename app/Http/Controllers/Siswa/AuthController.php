<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login siswa
     */
    public function showLoginForm()
    {
        return view('siswa.auth.login');
    }

    /**
     * Proses login siswa
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'nis' => 'required|string',
            'password' => 'required|string',
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek siswa berdasarkan NIS
        $student = Siswa::where('nis', $request->nis)->first();

        if (!$student) {
            return back()->withErrors(['nis' => 'NIS tidak ditemukan.'])->withInput();
        }

        // Verifikasi password
        if (!Hash::check($request->password, $student->password)) {
            return back()->withErrors(['nis' => 'Password salah.'])->withInput();
        }

        // Login manual dengan guard siswa
        Auth::guard('siswa')->login($student, $request->boolean('remember'));

        // Regenerasi session
        $request->session()->regenerate();

        // Redirect ke dashboard siswa
        return redirect()->intended(route('siswa.dashboard'))
            ->with('success', 'Selamat datang, ' . $student->nama . '!');
    }

    /**
     * Logout siswa
     */
    public function logout(Request $request)
    {
        Auth::guard('siswa')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('siswa.login')
            ->with('success', 'Anda telah logout dengan aman.');
    }
}
