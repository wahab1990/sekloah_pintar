<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    /* =========================
     * HALAMAN RINGKASAN CHECKOUT
     * ========================= */
    public function show(Request $request, Produk $produk)
    {
        $model = $request->get('model', 'lepas');

        abort_unless(
            in_array($model, $produk->modelTersedia()),
            403,
            'Model pembelian tidak tersedia'
        );

        $harga = $produk->hargaAktif($model);

        return view('front.checkout.index', [
            'produk' => $produk,
            'model'  => $model,
            'harga'  => $harga,
        ]);
    }

    /* =========================
     * PROSES CHECKOUT
     * ========================= */
    public function process(Request $request, Produk $produk)
    {
        $request->validate([
            'model' => ['required', 'string'],
        ]);

        $model = $request->model;

        abort_unless(
            in_array($model, $produk->modelTersedia()),
            403,
            'Model pembelian tidak tersedia'
        );

        $pelanggan = auth()->user();
        abort_unless($pelanggan, 403, 'Silakan login terlebih dahulu');

        $harga = $produk->hargaAktif($model);

        DB::beginTransaction();

        try {
            /* =========================
             * 1. PESANAN (HEADER)
             * ========================= */
            $pesanan = Pesanan::create([
                'kode'         => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'pelanggan_id' => $pelanggan->id,
                'status'       => 'menunggu',
                'total'        => 0, // dihitung setelah item
                'catatan'      => [
                    'produk_id' => $produk->id,
                    'model'     => $model,
                ],
            ]);

            /* =========================
             * 2. PESANAN ITEM
             * ========================= */
            $item = PesananItem::create([
                'pesanan_id' => $pesanan->id,
                'produk_id'  => $produk->id,
                'model'      => $model,
                'harga'      => $harga,
                'qty'        => 1,
                'subtotal'   => $harga, // harga x qty
            ]);

            /* =========================
             * 3. UPDATE TOTAL PESANAN
             * ========================= */
            $pesanan->update([
                'total' => $item->subtotal,
            ]);

            /* =========================
             * 4. INVOICE
             * ========================= */
            $invoice = Invoice::create([
                'nomor'        => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'pesanan_id'   => $pesanan->id,
                'jumlah'       => $pesanan->total,
                'fee'          => 0,
                'total_bayar'  => $pesanan->total,
                'status'       => 'menunggu',
                'jatuh_tempo'  => Carbon::now()->addHours(24),
                'catatan'      => [
                    'produk_id' => $produk->id,
                    'model'     => $model,
                ],
            ]);

            DB::commit();

            return redirect()
                ->route('invoice.show', $invoice->id)
                ->with('success', 'Pesanan berhasil dibuat, silakan lakukan pembayaran');

        } catch (\Throwable $e) {
            DB::rollBack();

            report($e);

            return back()->withErrors([
                'checkout' => 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.',
            ]);
        }
    }
}
