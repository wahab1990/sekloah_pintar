<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;
use Throwable;

class SiswaAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('siswa.login', [
            'namaSekolah' => setting('nama_sekolah'),
            'warnaTema'   => setting('warna_tema', '#2563eb'),
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'nis' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'nis' => $request->nis,
            'password' => $request->password,
        ];

        try {
            // Logging awal
            Log::info("🟡 [SISWA LOGIN ATTEMPT] NIS: {$request->nis}");

            $siswa = Siswa::where('nis', $request->nis)->first();

            if (!$siswa) {
                Log::warning("🔴 [LOGIN FAIL] Siswa tidak ditemukan: {$request->nis}");
                return back()->withErrors(['nis' => 'Siswa tidak ditemukan.']);
            }

            if (!Hash::check($request->password, $siswa->password)) {
                Log::warning("🔴 [LOGIN FAIL] Password salah untuk NIS: {$request->nis}");
                return back()->withErrors(['password' => 'Password salah.']);
            }

            if (Auth::guard('siswa')->attempt($credentials)) {
                $request->session()->regenerate();
                Log::info("✅ [LOGIN SUCCESS] NIS: {$request->nis} - Nama: {$siswa->nama}");
                return redirect()->intended('/siswa/dashboard');
            }

            Log::error("⚠️ [LOGIN FAIL] Auth::attempt gagal tanpa error jelas untuk NIS: {$request->nis}");
            return back()->withErrors(['nis' => 'Login gagal, periksa data Anda.']);
        } catch (Throwable $e) {
            // Tangkap semua error (termasuk DB atau config)
            Log::error("🔥 [LOGIN EXCEPTION] NIS: {$request->nis} | Error: " . $e->getMessage());
            return back()->withErrors(['nis' => 'Terjadi kesalahan sistem. Silakan coba lagi.']);
        }
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'min:6', 'confirmed'],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::guard('siswa')->user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Password berhasil diperbarui ✅');
    }
    public function logout(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info("👋 [LOGOUT] Siswa berhasil logout.");
        return redirect('/siswa/login');
    }
}
