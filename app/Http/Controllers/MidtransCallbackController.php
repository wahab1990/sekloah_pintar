<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        Log::info('Midtrans Callback', $payload);

        $setting = PaymentSetting::aktif('midtrans');

        if (! $setting) {
            return response()->json(['message'=>'Gateway not active'], 403);
        }

        // Validasi Signature
        $signatureKey = hash(
            'sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            $setting->server_key
        );

        if ($signatureKey !== $payload['signature_key']) {
            Log::warning('Invalid Midtrans Signature');
            return response()->json(['message'=>'Invalid signature'], 403);
        }

        $invoice = Invoice::where('nomor', $payload['order_id'])->first();

        if (! $invoice) {
            return response()->json(['message'=>'Invoice not found'], 404);
        }

        // Simpan / update pembayaran
        $pembayaran = Pembayaran::updateOrCreate(
            [
                'invoice_id' => $invoice->id,
                'reference'  => $payload['transaction_id'],
            ],
            [
                'metode'   => 'gateway',
                'channel'  => $payload['payment_type'],
                'status'   => $this->mapStatus($payload['transaction_status']),
                'jumlah'   => (int) $payload['gross_amount'],
                'dibayar_pada' => now(),
                'catatan'  => json_encode($payload),
            ]
        );

        // Jika berhasil
        if ($pembayaran->status === 'berhasil') {
            $invoice->update([
                'status' => 'lunas',
            ]);

            $invoice->pesanan->update([
                'status' => 'lunas',
            ]);
        }

        return response()->json(['message'=>'OK']);
    }

    protected function mapStatus(string $status): string
    {
        return match ($status) {
            'capture', 'settlement' => 'berhasil',
            'pending' => 'menunggu',
            default => 'gagal',
        };
    }
}
