<?php

namespace App\Http\Controllers\PPDB;

use App\Helpers\Fonnte;
use App\Http\Controllers\Controller;
use App\Models\WaliPpdb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthPpdbController extends Controller
{
    public function showLoginForm()
    {
        return view('ppdb.auth.login', [
            'title' => 'Login PPDB Sekolah Nurul Bayan',
        ]);
    }

    public function requestOtp(Request $request)
{
    $request->validate([
        'no_hp' => ['required', 'regex:/^(08|628)[0-9]{7,13}$/'], // Format valid
    ], [
        'no_hp.regex' => 'Format nomor WhatsApp tidak valid.',
    ]);

    $phone = $this->normalizePhone($request->no_hp);

    // Cari wali berdasarkan nomor standar (628xxxxxxxxxx)
    $wali = WaliPpdb::where('no_hp', $phone)->first();

    if (!$wali) {
        // Jika belum ada, buat akun baru
        $wali = WaliPpdb::create([
            'no_hp'    => $phone,
            'nama'     => 'Wali ' . substr($phone, -4),
            'email'    => 'ppdb_' . Str::random(8) . '@example.com',
            'password' => bcrypt(Str::random(16)),
        ]);
    }

    $otp = random_int(100000, 999999);

    $wali->update([
        'otp_code'       => $otp,
        'otp_expires_at' => now()->addMinutes(5),
    ]);

    $yayasan = \App\Models\Yayasan::first();
    $namaYayasan = $yayasan?->nama ?? 'PPDB Sekolah';

    if (class_exists(Fonnte::class)) {
        $msg  = "*PPDB {$namaYayasan}*\n\n";
        $msg .= "Kode OTP Anda: *{$otp}*\n";
        $msg .= "Berlaku selama 5 menit.\n\n";
        $msg .= "Jangan berikan kode ini kepada siapapun.";

        Fonnte::send($phone, $msg);
    }

    session([
        'ppdb_pending_wali_id' => $wali->id,
        'ppdb_pending_no_hp'   => $request->no_hp,
    ]);

    return redirect()
        ->route('ppdb.verify-otp-form')
        ->with('status', 'Kode OTP telah dikirim ke WhatsApp Anda.');
}


    public function showOtpForm()
    {
        if (! session('ppdb_pending_wali_id')) {
            return redirect()->route('ppdb.login');
        }

        return view('ppdb.auth.verify-otp', [
            'title' => 'Verifikasi OTP - PPDB Sekolah Nurul Bayan',
            'no_hp' => session('ppdb_pending_no_hp'),
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $waliId = session('ppdb_pending_wali_id');

        if (! $waliId) {
            return redirect()->route('ppdb.login')
                ->withErrors(['otp' => 'Sesi OTP tidak ditemukan, silakan login ulang.']);
        }

        $wali = WaliPpdb::find($waliId);

        if (! $wali || ! $wali->otp_code || ! $wali->otp_expires_at) {
            return back()->withErrors(['otp' => 'OTP tidak valid, silakan minta ulang.']);
        }

        if (now()->greaterThan($wali->otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP sudah kadaluarsa, silakan minta ulang.']);
        }

        if ($wali->otp_code !== $request->otp) {
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        // OTP valid
        $wali->update([
            'otp_code'       => null,
            'otp_expires_at' => null,
        ]);

        session()->forget(['ppdb_pending_wali_id', 'ppdb_pending_no_hp']);

        Auth::guard('ppdb')->login($wali);
        $request->session()->regenerate();

        return redirect()->route('ppdb.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('ppdb')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ppdb.login');
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (Str::startsWith($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (! Str::startsWith($digits, '62')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }
}
