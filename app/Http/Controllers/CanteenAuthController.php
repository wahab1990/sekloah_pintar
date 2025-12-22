<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CanteenAuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLoginForm()
    {
        return view('canteen.auth.login');
    }

    /**
     * Proses login staf kantin
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Coba login dengan guard kantin
        if (Auth::guard('kantin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('kantin')->user();

            // kirim info role ke session flash
            session()->flash('success', "Selamat datang {$user->nama_staf}, Anda login sebagai {$user->jabatan}");

            return redirect()->intended('/kantin/dashboard');
        }


        // Kalau gagal login
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    /**
     * Logout staf kantin
     */
    public function logout(Request $request)
    {
        Auth::guard('kantin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('kantin.login')
            ->with('success', 'Anda telah logout.');
    }
}
