<?php

namespace App\Services\Autopilot;

use App\Models\Pesanan;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class AutopilotService
{
    public function buatInvoiceDariPesanan(Pesanan $pesanan): Invoice
    {
        return DB::transaction(function () use ($pesanan) {

            $pesanan->load('items');

            if ($pesanan->items->isEmpty()) {
                throw new \Exception('Pesanan tidak memiliki item.');
            }

            $pesanan->hitungTotal();
            $pesanan->update(['status' => 'menunggu']);

            return Invoice::create([
                'nomor'       => 'INV-' . now()->format('YmdHis') . rand(100,999),
                'pesanan_id'  => $pesanan->id,
                'status'      => 'menunggu',
                'jumlah'      => $pesanan->total,
                'fee'         => 0,
                'total_bayar' => $pesanan->total,
                'jatuh_tempo' => now()->addDay(),
            ]);
        });
    }
}
