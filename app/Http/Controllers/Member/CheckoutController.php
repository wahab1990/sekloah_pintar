<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Pesanan;
use App\Models\Invoice;
use App\Services\WhatsappService;

class CheckoutController extends Controller
{
    /**
     * Proses checkout
     */
    public function process(Request $request)
    {
        Log::info('CHECKOUT START');

        $pelangganId = session('pelanggan_id');
        Log::info('PELAGGAN ID', ['pelanggan_id' => $pelangganId]);

        if (! $pelangganId) {
            Log::warning('CHECKOUT GAGAL: pelanggan belum login');
            return redirect()->route('member.login');
        }

        // Ambil pesanan + invoice
        $order = Pesanan::with(['items', 'invoice', 'pelanggan'])
            ->where('pelanggan_id', $pelangganId)
            ->where('status', 'draft')
            ->first();

        Log::info('ORDER DRAFT', [
            'order_id' => optional($order)->id,
            'item_count' => optional($order?->items)->count(),
        ]);

        if (! $order || $order->items->isEmpty()) {
            Log::warning('CHECKOUT GAGAL: keranjang kosong');
            return redirect()
                ->route('member.cart')
                ->with('error', 'Keranjang masih kosong');
        }

        if ($order->invoice) {
            Log::info('CHECKOUT: invoice sudah ada', [
                'invoice_id' => $order->invoice->id,
            ]);

            return redirect()
                ->route('member.invoices.show', $order->invoice->id);
        }

        DB::transaction(function () use ($order) {

            Log::info('TRANSACTION START', ['order_id' => $order->id]);

            $order->hitungTotal();

            Log::info('TOTAL ORDER', [
                'total' => $order->total,
            ]);

            $order->update([
                'status' => 'menunggu',
            ]);

            $invoice = Invoice::create([
                'nomor'       => 'INV-' . now()->format('YmdHis') . rand(100, 999),
                'pesanan_id'  => $order->id,
                'status'      => 'menunggu',
                'jumlah'      => $order->total,
                'fee'         => 0,
                'total_bayar' => $order->total,
                'jatuh_tempo' => now()->addDay(),
            ]);

            Log::info('INVOICE CREATED', [
                'invoice_id' => $invoice->id,
                'nomor' => $invoice->nomor,
            ]);
        });

        // 🔄 Ambil ulang invoice & relasi
        $order->refresh()->load('invoice', 'pelanggan');
        $invoice = $order->invoice;

        Log::info('AFTER TRANSACTION', [
            'order_id' => $order->id,
            'invoice_id' => optional($invoice)->id,
            'no_wa' => optional($order->pelanggan)->no_wa,
        ]);

        /* ===============================
           🔔 KIRIM NOTIFIKASI WHATSAPP
        =============================== */
        if ($order->pelanggan && $order->pelanggan->no_wa) {

            $normalized = normalize_wa($order->pelanggan->no_wa);

            Log::info('WA PREPARE', [
                'raw' => $order->pelanggan->no_wa,
                'normalized' => $normalized,
            ]);

            // Susun detail item
            $itemLines = '';
            foreach ($order->items as $item) {
                $itemLines .= "- {$item->paket->produk->nama}\n";
                $itemLines .= "  Paket : {$item->paket->nama}\n";
                $itemLines .= "  Harga : Rp " . number_format($item->subtotal) . "\n\n";
            }

            $message = "📦 *Pesanan Berhasil Dibuat*

Halo Kak *{$order->pelanggan->nama}* 👋

Terima kasih telah melakukan pemesanan. Berikut detail pesanan Kakak:

🧾 *Kode Pesanan*
{$order->kode}

📋 *Detail Item*
{$itemLines}
💰 *Total Pembayaran*
Rp " . number_format($order->total) . "

⏳ *Status Pesanan*
MENUNGGU PEMBAYARAN

⏰ *Batas Pembayaran*
" . $invoice->jatuh_tempo->format('d M Y H:i') . "

Silakan lanjutkan pembayaran melalui link berikut:
👉 " . route('member.invoices.show', $invoice->id) . "

Jika ada pertanyaan, silakan hubungi admin kami 🙏
Terima kasih.";


            $result = WhatsappService::send(
                $order->pelanggan->no_wa,
                $message
            );

            Log::info('WA SEND RESULT', [
                'success' => $result,
            ]);
        } else {
            Log::warning('WA TIDAK DIKIRIM: no_wa kosong');
        }

        Log::info('CHECKOUT END');

        return redirect()
            ->route('member.invoices.show', $invoice->id)
            ->with('success', 'Invoice berhasil dibuat, silakan lakukan pembayaran');
    }
}
