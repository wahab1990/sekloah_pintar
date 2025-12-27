<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Lead;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Invoice;
use App\Services\Autopilot\KodeService;
use App\Services\Payment\MidtransService;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /* =========================
     * REGISTER
     * ========================= */
    public function register()
    {
        return view('member.register');
    }

    public function storeRegister(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'email' => 'nullable|email',
            'no_wa' => 'required',
        ]);

        $pelanggan = Pelanggan::create($data);

        Lead::create([
            'pelanggan_id' => $pelanggan->id,
            'status' => 'baru',
            'sumber' => 'Frontpage',
        ]);

        session(['pelanggan_id' => $pelanggan->id]);

        return redirect('/produk');
    }

    /* =========================
     * LOGIN (by WA)
     * ========================= */
    public function login()
    {
        return view('member.login');
    }

    public function storeLogin(Request $request)
    {
        $request->validate(['no_wa' => 'required']);

        $pelanggan = Pelanggan::where('no_wa', $request->no_wa)->first();

        if (! $pelanggan) {
            return back()->withErrors(['no_wa' => 'Nomor tidak terdaftar']);
        }

        session(['pelanggan_id' => $pelanggan->id]);

        return redirect('/produk');
    }

    /* =========================
     * PRODUK
     * ========================= */
    public function produk()
    {
        return view('member.produk', [
            'produk' => Produk::where('aktif', true)->get(),
        ]);
    }

    /* =========================
     * CHECKOUT
     * ========================= */
    public function checkout(Request $request, Produk $produk)
{
    $request->validate([
        'model' => 'required',
    ]);

    $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));

    // HITUNG HARGA DINAMIS
    $harga = $produk->hargaAktif($request->model);

    $pesanan = Pesanan::create([
        'kode' => KodeService::kodePesanan(),
        'pelanggan_id' => $pelanggan->id,
        'status' => 'menunggu',
    ]);

    PesananItem::create([
        'pesanan_id' => $pesanan->id,
        'produk_id' => $produk->id,
        'nama_produk' => $produk->nama . ' (' . strtoupper($request->model) . ')',
        'harga' => $harga,
        'qty' => 1,
    ]);

    $invoice = Invoice::create([
        'nomor' => KodeService::nomorInvoice(),
        'pesanan_id' => $pesanan->id,
        'status' => 'menunggu',
        'jumlah' => $harga,
        'total_bayar' => $harga,
        'catatan' => json_encode([
            'model_pembelian' => $request->model,
            'delivery_type'   => $produk->delivery_type,
        ]),
    ]);

    // MIDTRANS
    $snap = app(MidtransService::class)->createSnap($invoice);
    $invoice->update(['payment_url' => $snap['snap_url']]);

    return redirect('/member/invoice/' . $invoice->id);
}

    /* =========================
     * INVOICE
     * ========================= */
    public function invoice(Invoice $invoice)
    {
        return view('member.invoice', compact('invoice'));
    }

    /* =========================
     * RIWAYAT
     * ========================= */
    public function riwayat()
    {
        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));

        return view('member.riwayat', [
            'invoices' => Invoice::whereHas('pesanan', fn($q) =>
                $q->where('pelanggan_id', $pelanggan->id)
            )->latest()->get(),
        ]);
    }
}
