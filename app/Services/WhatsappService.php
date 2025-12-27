<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\WhatsappSetting;

class WhatsappService
{
    /**
     * Kirim pesan WhatsApp
     */
    public static function send(string $phone, string $message): bool
    {
        if (empty($phone) || empty($message)) {
            return false;
        }

        $setting = WhatsappSetting::where('is_active', 1)->first();

        if (! $setting) {
            return false;
        }

        // Normalisasi nomor pakai helper
        $phone = normalize_wa($phone);

        if ($phone === '') {
            return false;
        }

        // Delay kirim (jika ada)
        if ((int) $setting->delay > 0) {
            sleep((int) $setting->delay);
        }

        try {
            switch ($setting->provider) {

                case 'fonnte':
                    $response = Http::timeout(10)
                        ->withHeaders([
                            'Authorization' => $setting->token,
                        ])
                        ->post('https://api.fonnte.com/send', [
                            'target'  => $phone,
                            'message' => $message,
                            'sender'  => $setting->sender,
                        ]);
                    break;

                default:
                    return false;
            }

            // log jika gagal
            if (! $response->successful()) {
                Log::warning('WhatsApp send failed', [
                    'provider' => $setting->provider,
                    'phone'    => $phone,
                    'response' => $response->body(),
                ]);

                return false;
            }

            return true;

        } catch (\Throwable $e) {
            Log::error('WhatsApp exception', [
                'message' => $e->getMessage(),
                'phone'   => $phone,
            ]);

            return false;
        }
    }
}
