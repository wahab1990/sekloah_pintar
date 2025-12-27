<?php

namespace App\Services\Autopilot;

use Illuminate\Support\Str;

class KodeService
{
    public static function kodePesanan(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }

    public static function nomorInvoice(): string
    {
        return 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }

    public static function kodeTiket(): string
    {
        return 'TKT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}
