<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\PelangganAuth;
use App\Models\OtpWhatsapp;
use App\Models\WhatsappSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class MemberAuthController extends Controller
{
    public function showLogin()
    {
        return view('member.login');
    }

    /* ================= EMAIL LOGIN ================= */
    public function loginEmail(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $auth = PelangganAuth::where('email', $data['email'])->first();

        if (! $auth || ! Hash::check($data['password'], $auth->password)) {
            return back()->withErrors(['email' => 'Email atau password salah']);
        }

        session(['pelanggan_id' => $auth->pelanggan_id]);

        return redirect('/member/dashboard');
    }

    /* ================= OTP REQUEST ================= */
    public function requestOtp(Request $request)
    {
        $request->validate(['no_wa' => 'required']);

        $pelanggan = Pelanggan::where('no_wa', $request->no_wa)->first();

        if (! $pelanggan) {
            return back()->withErrors(['no_wa' => 'Nomor tidak terdaftar']);
        }

        $otp = rand(100000, 999999);

        OtpWhatsapp::create([
            'no_wa' => $request->no_wa,
            'otp' => $otp,
            'expired_at' => now()->addMinutes(5),
        ]);

        // Kirim WA (Fonnte)
        $wa = WhatsappSetting::aktif();
        if ($wa) {
            Http::withHeaders([
                'Authorization' => $wa->token
            ])->post('https://api.fonnte.com/send', [
                'target' => $request->no_wa,
                'message' => "Kode OTP Login Anda: *{$otp}*\nBerlaku 5 menit.",
            ]);
        }

        return back()->with('otp_sent', true)->with('no_wa', $request->no_wa);
    }

    /* ================= OTP VERIFY ================= */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'no_wa' => 'required',
            'otp' => 'required',
        ]);

        $otp = OtpWhatsapp::where('no_wa', $request->no_wa)
            ->where('otp', $request->otp)
            ->where('is_used', false)
            ->where('expired_at', '>', now())
            ->latest()
            ->first();

        if (! $otp) {
            return back()->withErrors(['otp' => 'OTP tidak valid atau expired']);
        }

        $otp->update(['is_used' => true]);

        $pelanggan = Pelanggan::where('no_wa', $request->no_wa)->first();

        session(['pelanggan_id' => $pelanggan->id]);

        return redirect('/member/dashboard');
    }

    public function logout()
    {
        session()->forget('pelanggan_id');
        return redirect('/member/login');
    }
}
