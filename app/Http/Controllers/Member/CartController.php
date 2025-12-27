<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\ProdukPaket;

class CartController extends Controller
{
    /**
     * Tampilkan keranjang
     */
    public function index()
{
    $pelangganId = session('pelanggan_id');

    $order = Pesanan::with([
            'invoice',
            'items.paket.produk'
        ])
        ->where('pelanggan_id', $pelangganId)
        ->whereIn('status', ['draft', 'menunggu'])
        ->orderByDesc('id')
        ->first();

    return view('member.cart.index', compact('order'));
}

    /**
     * Tambah paket ke keranjang
     */
    public function add(Request $request)
    {
        $request->validate([
            'produk_paket_id' => ['required', 'exists:produk_paket,id'],
        ]);

        $pelangganId = session('pelanggan_id');

        if (!$pelangganId) {
            return redirect()->route('login');
        }

        $paket = ProdukPaket::aktif()
            ->with('produk')
            ->findOrFail($request->produk_paket_id);

        DB::transaction(function () use ($pelangganId, $paket) {

            $pesanan = Pesanan::firstOrCreate(
                [
                    'pelanggan_id' => $pelangganId,
                    'status' => 'draft',
                ],
                [
                    'kode' => 'ORD-' . now()->format('YmdHis') . '-' . rand(100, 999),
                    'total' => 0,
                ]
            );

            // ❗ LOCK kalau sudah bukan draft
            if ($pesanan->status !== 'draft') {
                abort(403, 'Pesanan tidak dapat diubah');
            }

            $harga = $paket->total_harga;

            $item = PesananItem::where('pesanan_id', $pesanan->id)
                ->where('produk_paket_id', $paket->id)
                ->first();

            if ($item) {
                $item->qty += 1;
                $item->harga = $harga;
                $item->subtotal = $item->qty * $harga;
                $item->save();
            } else {
                PesananItem::create([
                    'pesanan_id' => $pesanan->id,
                    'produk_paket_id' => $paket->id,
                    'harga' => $harga,
                    'qty' => 1,
                    'subtotal' => $harga,
                ]);
            }

            $pesanan->hitungTotal();
        });

        return redirect()
            ->route('member.cart')
            ->with('success', 'Paket berhasil ditambahkan ke keranjang');
    }

    /**
     * Hapus item dari keranjang
     */
    public function remove($id)
    {
        $pelangganId = session('pelanggan_id');

        $item = PesananItem::where('id', $id)
            ->whereHas('pesanan', function ($q) use ($pelangganId) {
                $q->where('pelanggan_id', $pelangganId)
                  ->where('status', 'draft');
            })
            ->firstOrFail();

        $pesanan = $item->pesanan;

        // ❗ LOCK
        if ($pesanan->status !== 'draft') {
            abort(403, 'Pesanan tidak dapat diubah');
        }

        $item->delete();

        $pesanan->hitungTotal();

        return back()->with('success', 'Item dihapus dari keranjang');
    }
}
