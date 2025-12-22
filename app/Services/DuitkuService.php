<?php

namespace App\Services;

use App\Models\Yayasan;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class DuitkuService
{
    /**
     * Ambil daftar channel pembayaran dari Duitku (icon + kode + nama)
     * Bisa dipanggil tanpa argumen. $amount opsional hanya untuk simulasi biaya.
     */
    public static function getPaymentChannels(int $amount = 10000): array
    {
        $yayasan = Yayasan::first();

        $merchantCode = $yayasan->duitku_merchant_code;
        $apiKey       = $yayasan->duitku_api_key;
        $datetime     = now()->format('Y-m-d H:i:s');

        // ✅ Signature sesuai dokumen terbaru
        $signature = hash('sha256', $merchantCode . $amount . $datetime . $apiKey);

        $payload = [
            "merchantcode" => $merchantCode, // ✅ lowercase
            "amount"       => (string) $amount, // ✅ string bukan integer
            "datetime"     => $datetime,
            "signature"    => $signature,
        ];

        $url = $yayasan->duitku_sandbox
            ? "https://sandbox.duitku.com/webapi/api/merchant/paymentmethod/getpaymentmethod"
            : "https://passport.duitku.com/webapi/api/merchant/paymentmethod/getpaymentmethod";

        \Log::info("DUITKU CHANNEL REQUEST", $payload);

        $resp = Http::asJson()->post($url, $payload)->json();

        \Log::info("DUITKU CHANNEL RESPONSE", $resp);

        return $resp['paymentFee'] ?? [];
    }

    /**
     * Create invoice All Channel (redirect ke halaman bayar)
     */
    public static function createInvoice(
        string $merchantOrderId,
        int $amount,
        string $productDetail,
        string $customerName,
        string $customerEmail,
        string $returnUrl
    ): array {
        $yayasan = Yayasan::first();

        $merchantCode = $yayasan->duitku_merchant_code;
        $apiKey       = $yayasan->duitku_api_key;
        $isSandbox    = (int) $yayasan->duitku_sandbox === 1;

        // Signature untuk createinvoice: md5(merchantCode + merchantOrderId + paymentAmount + apiKey)
        $signature = md5($merchantCode . $merchantOrderId . $amount . $apiKey);

        $payload = [
            'merchantCode'    => $merchantCode,
            'paymentAmount'   => (int) $amount,
            'merchantOrderId' => $merchantOrderId,
            'productDetails'  => $productDetail,
            'customerVaName'  => $customerName,
            'email'           => $customerEmail,
            'callbackUrl'     => url('/duitku/callback'),
            'returnUrl'       => $returnUrl,
            'signature'       => $signature,
            'expiryPeriod'    => 60,
        ];

        $url = $isSandbox
            ? 'https://sandbox.duitku.com/api/merchant/createinvoice'
            : 'https://passport.duitku.com/api/merchant/createinvoice';

        $resp = Http::withHeaders(['Content-Type' => 'application/json'])
            ->post($url, $payload)
            ->json();

        if (!is_array($resp) || empty($resp['paymentUrl'])) {
            throw new \Exception('DUITKU ERROR: ' . json_encode($resp));
        }

        return $resp;
    }
}
