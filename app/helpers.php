<?php

use App\Models\CompanySetting;

if (! function_exists('company')) {
    function company(): ?CompanySetting
    {
        return CompanySetting::aktif();
    }
}

if (! function_exists('normalize_wa')) {
    function normalize_wa(string $number): string
    {
        // hapus spasi, strip, dll
        $number = preg_replace('/[^0-9]/', '', $number);

        // jika diawali 08 → 628
        if (str_starts_with($number, '08')) {
            return '628' . substr($number, 2);
        }

        // jika diawali 8 → 628
        if (str_starts_with($number, '8')) {
            return '628' . $number;
        }

        // jika diawali 62 → sudah benar
        if (str_starts_with($number, '62')) {
            return $number;
        }

        return $number;
    }
}

if (! function_exists('cartCount')) {
    function cartCount(): int
    {
        $pelangganId = session('pelanggan_id');

        if (! $pelangganId) {
            return 0;
        }

        $order = \App\Models\Pesanan::where('pelanggan_id', $pelangganId)
            ->where('status', 'draft')
            ->withCount('items')
            ->first();

        return $order?->items_count ?? 0;
    }
}

function menungguCount()
{
    if (! session('pelanggan_id')) {
        return 0;
    }

    return \App\Models\Pesanan::where('pelanggan_id', session('pelanggan_id'))
        ->where('status', 'menunggu')
        ->count();
}
