<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\PelangganAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('member.auth.login');
    }

    public function showRegister()
    {
        return view('member.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:pelanggan_auth,email'],
            'no_wa' => ['nullable','string','max:30'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_wa' => $data['no_wa'] ? $this->normalizeWa($data['no_wa']) : null,
        ]);

        PelangganAuth::create([
            'pelanggan_id' => $pelanggan->id,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        session(['pelanggan_id' => $pelanggan->id]);

        return redirect()->route('member.dashboard')->with('success', 'Akun berhasil dibuat.');
    }

    public function loginEmail(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        $auth = PelangganAuth::where('email', $data['email'])->first();

        if (!$auth || !Hash::check($data['password'], $auth->password)) {
            return back()->with('error', 'Email / password salah.')->withInput();
        }

        session(['pelanggan_id' => $auth->pelanggan_id]);

        return redirect()->route('member.dashboard')->with('success', 'Login berhasil.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('pelanggan_id');
        $request->session()->regenerate();

        return redirect()->route('member.login')->with('success', 'Logout berhasil.');
    }

    private function normalizeWa(string $wa): string
    {
        $wa = preg_replace('/[^0-9]/', '', $wa) ?? '';
        if (Str::startsWith($wa, '0')) $wa = '62' . substr($wa, 1);
        if (!Str::startsWith($wa, '62')) $wa = '62' . $wa;
        return $wa;
    }
}
