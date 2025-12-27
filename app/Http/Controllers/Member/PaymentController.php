<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function pay($invoiceId)
    {
        $invoice = Invoice::with('pesanan.items.paket.produk')
            ->where('status', 'menunggu')
            ->findOrFail($invoiceId);

        // Buat SNAP TOKEN
        $params = [
            'transaction_details' => [
                'order_id'     => $invoice->nomor,
                'gross_amount' => $invoice->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $invoice->pesanan->pelanggan->nama ?? 'Pelanggan',
            ],
            'item_details' => $invoice->pesanan->items->map(function ($item) {
                return [
                    'id'       => $item->paket->kode,
                    'price'    => $item->harga,
                    'quantity' => $item->qty,
                    'name'     => $item->paket->nama,
                ];
            })->toArray(),
        ];

        $snapToken = Snap::getSnapToken($params);

        // Simpan payment_url
        $invoice->update([
            'payment_url' => $snapToken,
        ]);

        return view('member.payment.pay', compact('invoice', 'snapToken'));
    }
}
