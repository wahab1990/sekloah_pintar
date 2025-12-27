<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use App\Services\ApplicationService;

class PaymentCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $signature = hash(
            'sha512',
            $request->order_id .
                $request->status_code .
                $request->gross_amount .
                $serverKey
        );

        if ($signature !== $request->signature_key) {
            abort(403);
        }

        $invoice = Invoice::where('nomor', $request->order_id)->firstOrFail();



        if ($request->transaction_status === 'settlement') {
            DB::transaction(function () use ($invoice) {

                $invoice->update(['status' => 'lunas']);
                $invoice->pesanan->update(['status' => 'lunas']);

                // 🔥 AKTIFKAN APLIKASI
                ApplicationService::activateFromInvoice($invoice);
            });
        }


        return response()->json(['status' => 'ok']);
    }
}
