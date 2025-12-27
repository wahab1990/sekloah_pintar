<?php

namespace App\Services\Autopilot;

use App\Models\Invoice;
use App\Models\ProdukBerkas;
use Illuminate\Support\Facades\URL;

class DeliveryService
{
    public function handle(Invoice $invoice): void
    {
        $item   = $invoice->pesanan->items->first();
        $produk = $item->produk;

        match ($produk->delivery_type) {
            'download' => $this->deliveryDownload($invoice),
            'akses' => $this->deliveryAkses($invoice),
            'provisioning' => $this->deliveryProvisioning($invoice),
            default => null,
        };
    }

    protected function deliveryDownload(Invoice $invoice)
    {
        // generate signed download link
        $file = ProdukBerkas::whereHas(
            'versi',
            fn($q) =>
            $q->where('produk_id', $invoice->pesanan->items->first()->produk_id)
        )->first();

        if (! $file) return;

        $link = URL::temporarySignedRoute(
            'download.produk',
            now()->addDays(3),
            ['file' => $file->id]
        );

        $invoice->update([
            'catatan' => json_encode(array_merge(
                json_decode($invoice->catatan, true),
                ['download_link' => $link]
            ))
        ]);
    }

    protected function deliveryAkses(Invoice $invoice)
    {
        // future: aktifkan akun / lisensi
    }

    protected function deliveryProvisioning(Invoice $invoice)
    {
        // future: admin provisioning subdomain/domain
    }
}
