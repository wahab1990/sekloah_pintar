<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Kirim WhatsApp via Fonnte
     */
    public static function sendMessage(string $target, string $message, ?string $token = null): array
    {
        // Normalisasi nomor → hanya angka
        $target = preg_replace('/[^0-9]/', '', $target);

        // Convert 08xxxx → 628xxxx
        if (str_starts_with($target, '0')) {
            $target = '62' . substr($target, 1);
        }

        // Sudah dalam format +62 → hapus tanda +
        if (str_starts_with($target, '+')) {
            $target = substr($target, 1);
        }

        // Ambil token dari DB jika tidak diset manual
        if (!$token) {
            $setting = \App\Models\WhatsappSetting::where('aktif', 1)->first();
            $token = $setting?->api_token;
        }

        // Fallback ambil token dari tabel Yayasan jika WhatsappSetting tidak ada
        if (!$token) {
            $token = \App\Models\Yayasan::first()?->fonnte_token;
        }

        if (!$token) {
            Log::error('[Fonnte] Gagal: Token WA tidak ditemukan!');
            return ['success' => false, 'error' => 'TOKEN_NOT_FOUND'];
        }

        try {
            $response = Http::asMultipart()
                ->withHeaders([
                    'Authorization' => $token
                ])
                ->post('https://api.fonnte.com/send', [
                    'target'  => $target,
                    'message' => $message,
                ]);

            $json = $response->json();

            Log::info('[Fonnte Response]', $json ?? []);

            return $json ?? ['success' => false, 'error' => 'EMPTY_RESPONSE'];
        } catch (\Throwable $e) {
            Log::error('[Fonnte Exception] '.$e->getMessage());
            return ['success' => false, 'error' => 'EXCEPTION'];
        }
    }


    /**
     * Format OTP + Branding Yayasan
     */
    public static function sendOtp(string $target, string $otp): array
    {
        $yayasan = \App\Models\Yayasan::first();
        $nama = $yayasan?->nama ?? 'PPDB Sekolah';

        $message =
            "🔐 *Verifikasi OTP – {$nama}*\n\n".
            "Kode OTP Anda: *{$otp}*\n".
            "Berlaku 5 menit\n\n".
            "⚠ Jangan berikan kode ini kepada siapapun!";

        return self::sendMessage($target, $message);
    }
}
