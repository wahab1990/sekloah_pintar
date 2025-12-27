<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Invoice;
use Carbon\Carbon;

class ApplicationService
{
    public static function activateFromInvoice(Invoice $invoice): void
    {
        $pesanan = $invoice->pesanan->load('items.paket.produk');
        $pelanggan = $pesanan->pelanggan;

        foreach ($pesanan->items as $item) {
            $paket = $item->paket;
            $produk = $paket->produk;

            $expiredAt = $paket->masa_aktif
                ? Carbon::now()->addDays($paket->masa_aktif)
                : null;

            Application::create([
                'produk_id'     => $produk->id,
                'pelanggan_id'  => $pelanggan->id,
                'nama_instansi' => $pelanggan->perusahaan ?? $pelanggan->nama,
                'model_layanan' => $produk->delivery_type,
                'status'        => 'aktif',
                'activated_at'  => now(),
                'expired_at'    => $expiredAt,
            ]);
        }
    }
}
