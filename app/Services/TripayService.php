<?php

namespace App\Services;

use App\Models\Yayasan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TripayService
{
    protected $yayasan;

    public function __construct()
    {
        $this->yayasan = Yayasan::first();
    }

    private function baseUrl()
    {
        return $this->yayasan->tripay_sandbox
            ? 'https://tripay.co.id/api-sandbox'
            : 'https://tripay.co.id/api';
    }
    public static function fromYayasan($yayasan)
    {
        // ✅ Buat instance baru TripayService yang mengambil kredensial langsung dari database
        $service = new self();
        $service->yayasan = $yayasan;
        return $service;
    }
    /**
     * Ambil daftar channel pembayaran Tripay
     */
    public function getChannels()
    {
        $url = $this->baseUrl() . '/merchant/payment-channel';

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->yayasan->tripay_api_key}"
        ])->get($url)->json();

        return $response['data'] ?? [];
    }

    /**
     * Membuat transaksi Tripay
     */
    public function createTransaction($deposit, $siswa, $wali, $method)
    {
        $merchantRef = 'DEP-' . $deposit->id;

        $payload = [
            'method'         => $method,
            'merchant_ref' => 'DEP-' . $deposit->id,
            'amount'         => (int) $deposit->amount,

            // ✅ Diganti: customer = wali santri
            'customer_name'  => $wali->nama,
            'customer_email' => $wali->email ?? 'email@dummy.com',
            'customer_phone' => $wali->no_hp ?? '08123456789',

            'order_items'    => [
                [
                    'sku'      => 'TOPUP-' . $siswa->id,
                    'name'     => "Topup Saldo {$siswa->nama}",
                    'price'    => (int) $deposit->amount,
                    'quantity' => 1,
                ]
            ],

            'callback_url'   => url('/tripay/callback'),
            'return_url'     => route('ortu.topup.history'),
            'expired_time'   => time() + (24 * 60 * 60),

            // ✅ Signature benar sesuai Tripay Docs
            'signature'      => hash_hmac(
                'sha256',
                $this->yayasan->tripay_merchant_code . $merchantRef . $deposit->amount,
                $this->yayasan->tripay_private_key
            ),
        ];

        Log::info('TRIPAY CREATE TRANSACTION REQUEST', $payload);

        $response = Http::withToken($this->yayasan->tripay_api_key)
            ->post($this->baseUrl() . '/transaction/create', $payload)
            ->json();

        Log::info('TRIPAY CREATE TRANSACTION RESPONSE', $response);

        return $response;
    }

    /**
     * Cek status transaksi
     */
    public function checkTransactionStatus($reference)
    {
        $url = $this->baseUrl() . '/transaction/detail?reference=' . $reference;

        $response = Http::withToken($this->yayasan->tripay_api_key)
            ->get($url)
            ->json();

        return $response;
    }

    public function createBillPayment($tagihan, $wali, $channel, $amount, $fee)
{
    $merchantRef = 'BILL-' . $tagihan->id . '-' . strtoupper(Str::random(6));
    $total = $amount + $fee;

    $payload = [
        'method'         => $channel,
        'merchant_ref'   => $merchantRef,
        'amount'         => $total,
        'customer_name'  => $wali->nama,
        'customer_email' => $wali->email ?? 'email@dummy.com',
        'customer_phone' => $wali->no_hp ?? '08123456789',
        'order_items'    => [[
            'sku'      => 'TAGIHAN-' . $tagihan->id,
            'name'     => 'Pembayaran ' . ($tagihan->jenisTagihan->nama_jenis ?? 'Tagihan'),
            'price'    => $total,
            'quantity' => 1,
        ]],
        'callback_url'   => route('tripay.callback'),
        'return_url'     => route('ortu.tagihan.return', ['payment' => $merchantRef]),
        'expired_time'   => time() + 86400,
        'signature'      => hash_hmac('sha256',
            $this->yayasan->tripay_merchant_code . $merchantRef . $total,
            $this->yayasan->tripay_private_key
        ),
    ];

    $response = Http::withToken($this->yayasan->tripay_api_key)
        ->post($this->baseUrl() . '/transaction/create', $payload)
        ->json();

    return [
        'success' => $response['success'] ?? false,
        'data' => $response['data'] ?? null,
        'merchant_ref' => $merchantRef,
        'message' => $response['message'] ?? null
    ];
}

}
