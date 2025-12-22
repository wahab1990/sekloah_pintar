<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('guru')->check()) {
            return redirect()->route('guru.dashboard');
        }

        return view('guru.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:4',
        ]);

        $credentials = $request->only('email', 'password');

        // 🧠 Coba login pakai guard "guru"
        if (Auth::guard('guru')->attempt($credentials)) {
            $guru = Auth::guard('guru')->user();

            // Simpan sesi manual untuk kompatibilitas lama
            session([
                'guru_id'     => $guru->id,
                'guru_nama'   => $guru->nama,
                'lembaga_id'  => $guru->lembaga_id,
                'guru_email'  => $guru->email,
            ]);

            $guru->update(['last_login_at' => now()]);

            return redirect()->route('guru.dashboard')
                ->with('success', 'Selamat datang kembali, ' . $guru->nama . ' 👋');
        }

        return back()->withErrors(['login' => 'Email atau password salah.']);
    }

    public function logout()
    {
        Auth::guard('guru')->logout();
        session()->flush();

        return redirect()
            ->route('guru.login')
            ->with('success', 'Anda telah logout dengan aman ✅');
    }
}
