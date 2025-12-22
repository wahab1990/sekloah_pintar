<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WaliSantri;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('ortu')->check()) {
            return redirect()->route('ortu.dashboard');
        }

        return view('ortu.auth.login');    
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string', 
            'password' => 'required|min:4',
        ]);

        // 🔍 Cari berdasarkan email atau no hp
        $wali = WaliSantri::where('email', $request->login)
                    ->orWhere('no_hp', $request->login)
                    ->first();

        Log::info('Login attempt wali santri', [
            'input' => $request->login,
            'found' => $wali ? true : false,
        ]);

        // ❌ Jika user tidak ditemukan atau password salah
        if (!$wali || !Hash::check($request->password, $wali->password)) {
            return back()->with('error', 'Email / No HP atau password salah')->withInput();
        }

        // ✅ LOGIN SESUAI GUARD
        Auth::guard('ortu')->login($wali);

        Log::info('Login wali santri berhasil', [
            'wali_id' => $wali->id,
        ]);

        return redirect()->route('ortu.dashboard')
            ->with('success', 'Selamat datang, ' . $wali->nama);
    }

    public function logout()
    {
        Auth::guard('ortu')->logout();
        return redirect()->route('ortu.login')->with('success', 'Anda berhasil logout');
    }
}
