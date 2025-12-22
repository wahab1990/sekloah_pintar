<?php

namespace App\Helpers;

use App\Models\WhatsappSetting;
use Illuminate\Support\Facades\Http;

class Fonnte
{
    public static function send($target, $message)
    {
        // Ambil setting yang aktif
        $wa = WhatsappSetting::where('aktif', 1)->first();

        if (!$wa || !$wa->api_token) {
            return false; // Tidak error, hanya tidak mengirim
        }

        // Normalisasi nomor HP → 62 format
        $target = preg_replace('/[^0-9]/', '', $target);
        if (substr($target, 0, 1) == '0') {
            $target = '62' . substr($target, 1);
        }

        return Http::withHeaders([
            'Authorization' => $wa->api_token,
        ])
        ->asMultipart()
        ->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ])
        ->json();
    }
}
