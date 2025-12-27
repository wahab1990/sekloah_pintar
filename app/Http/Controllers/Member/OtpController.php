<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\OtpWhatsapp;
use App\Models\WhatsappSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OtpController extends Controller
{
    /**
     * Halaman verifikasi OTP
     */
    public function showVerify()
    {
        if (! session('otp_no_wa')) {
            return redirect()->route('member.login');
        }

        return view('member.auth.otp-verify');
    }

    /**
     * Request OTP WhatsApp
     */
    public function requestOtp(Request $request)
    {
        $request->validate([
            'no_wa' => ['required', 'string', 'min:9'],
        ], [
            'no_wa.required' => 'Nomor WhatsApp wajib diisi',
        ]);

        // 🔑 NORMALISASI NOMOR
        $noWa = normalize_wa($request->no_wa);

        // Cek pelanggan
        $pelanggan = Pelanggan::where('no_wa', $noWa)->first();
        if (! $pelanggan) {
            return back()->withErrors([
                'no_wa' => 'Nomor WhatsApp tidak terdaftar',
            ]);
        }

        // 🚫 RATE LIMIT OTP (1 OTP / 1 MENIT)
        $lastOtp = OtpWhatsapp::where('no_wa', $noWa)
            ->latest()
            ->first();

        if ($lastOtp && $lastOtp->created_at->diffInSeconds(now()) < 60) {
            return back()->withErrors([
                'no_wa' => 'Silakan tunggu 1 menit sebelum meminta OTP lagi',
            ]);
        }

        // GENERATE OTP
        $otp = rand(100000, 999999);

        // SIMPAN OTP (PAKAI NOMOR YANG SUDAH DINORMALISASI)
        OtpWhatsapp::create([
            'no_wa'       => $noWa,
            'otp'         => $otp,
            'expired_at'  => now()->addMinutes(5),
            'is_used'     => false,
        ]);

        // =========================
        // KIRIM OTP VIA FONNTE
        // =========================
        $wa = WhatsappSetting::aktif();

        if ($wa && $wa->token) {
            try {
                Http::withHeaders([
                    'Authorization' => $wa->token,
                ])->post('https://api.fonnte.com/send', [
                    'target'  => $noWa,
                    'message' =>
                        "🔐 *Kode OTP Login*\n\n"
                        . "Kode Anda: *{$otp}*\n"
                        . "Berlaku 5 menit.\n\n"
                        . "_Jangan bagikan kode ini kepada siapa pun._",
                ]);
            } catch (\Throwable $e) {
                Log::error('Gagal kirim OTP WhatsApp', [
                    'no_wa' => $noWa,
                    'error' => $e->getMessage(),
                ]);

                return back()->withErrors([
                    'no_wa' => 'Gagal mengirim OTP. Silakan coba lagi.',
                ]);
            }
        } else {
            return back()->withErrors([
                'no_wa' => 'Layanan WhatsApp belum dikonfigurasi',
            ]);
        }

        // SIMPAN SESSION
        session([
            'otp_no_wa' => $noWa,
        ]);

        return redirect()
            ->route('member.otp.form')
            ->with('success', 'OTP berhasil dikirim ke WhatsApp Anda.');
    }

    /**
     * Verifikasi OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi',
            'otp.digits'   => 'Kode OTP harus 6 digit',
        ]);

        $noWa = session('otp_no_wa');

        if (! $noWa) {
            return redirect()->route('member.login');
        }

        // CARI OTP VALID
        $otp = OtpWhatsapp::where('no_wa', $noWa)
            ->where('otp', $request->otp)
            ->where('is_used', false)
            ->where('expired_at', '>', now())
            ->latest()
            ->first();

        if (! $otp) {
            return back()->withErrors([
                'otp' => 'OTP tidak valid atau sudah kadaluarsa',
            ]);
        }

        // TANDAI OTP TERPAKAI
        $otp->update(['is_used' => true]);

        // LOGIN PELANGGAN
        $pelanggan = Pelanggan::where('no_wa', $noWa)->first();

        if (! $pelanggan) {
            return redirect()->route('member.login');
        }

        session([
            'pelanggan_id' => $pelanggan->id,
        ]);

        session()->forget('otp_no_wa');

        return redirect()->route('member.dashboard');
    }
}
