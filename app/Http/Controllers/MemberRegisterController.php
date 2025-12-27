<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\PelangganAuth;
use App\Models\OtpWhatsapp;
use App\Models\WhatsappSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class MemberRegisterController extends Controller
{
    public function showForm()
    {
        return view('member.register');
    }

    /* ================= KIRIM OTP ================= */
    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:pelanggan,email',
            'no_wa'    => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $otp = rand(100000, 999999);

        OtpWhatsapp::create([
            'no_wa'      => $data['no_wa'],
            'otp'        => $otp,
            'expired_at'=> now()->addMinutes(5),
        ]);

        // kirim WA via Fonnte
        $wa = WhatsappSetting::aktif();
        if ($wa) {
            Http::withHeaders([
                'Authorization' => $wa->token,
            ])->post('https://api.fonnte.com/send', [
                'target'  => $data['no_wa'],
                'message' => "Kode OTP Anda: *{$otp}*\nBerlaku 5 menit.",
            ]);
        }

        session([
            'register_data' => $data,
            'otp_sent' => true,
        ]);

        return back()->with('otp_sent', true);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $data = session('register_data');
        if (!$data) {
            return back()->with('error', 'Session registrasi tidak valid');
        }

        $otp = OtpWhatsapp::where('no_wa', $data['no_wa'])
            ->where('otp', $request->otp)
            ->where('expired_at', '>', now())
            ->where('is_used', false)
            ->latest()
            ->first();

        if (!$otp) {
            return back()->with('error', 'OTP salah atau expired');
        }

        $otp->update(['is_used' => true]);

        $pelanggan = Pelanggan::create([
            'nama'  => $data['nama'],
            'email' => $data['email'],
            'no_wa' => $data['no_wa'],
        ]);

        PelangganAuth::create([
            'pelanggan_id' => $pelanggan->id,
            'email'        => $data['email'],
            'password'     => bcrypt($data['password']),
        ]);

        session()->forget('register_data');
        session(['pelanggan_id' => $pelanggan->id]);

        return redirect('/member/dashboard');
    }
}
    