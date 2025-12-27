<?php

namespace App\Services\Payment;

use App\Models\Invoice;
use App\Models\PaymentSetting;
use App\Models\PaymentChannel;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    protected PaymentSetting $setting;

    public function __construct()
    {
        $this->setting = PaymentSetting::aktif('midtrans');

        if (! $this->setting) {
            throw new \Exception('Midtrans belum diaktifkan di Payment Setting.');
        }

        Config::$serverKey    = $this->setting->server_key;
        Config::$isProduction = $this->setting->environment === 'production';
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * Generate SNAP Token & URL
     */
    public function createSnap(Invoice $invoice): array
    {
        $pesanan  = $invoice->pesanan;
        $pelanggan = $pesanan->pelanggan;

        $itemDetails = [];

        foreach ($pesanan->items as $item) {
            $itemDetails[] = [
                'id'       => $item->produk_id,
                'price'    => $item->harga,
                'quantity' => $item->qty,
                'name'     => $item->nama_produk,
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $invoice->nomor,
                'gross_amount' => $invoice->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $pelanggan->nama,
                'email'      => $pelanggan->email,
                'phone'      => $pelanggan->no_wa,
            ],
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => $this->setting->return_url,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return [
            'snap_token' => $snapToken,
            'snap_url'   => 'https://app.midtrans.com/snap/v2/vtweb/'.$snapToken,
        ];
    }
}
