<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function show($id)
    {
        $pelangganId = session('pelanggan_id');

        $invoice = Invoice::whereHas('pesanan', function ($q) use ($pelangganId) {
                $q->where('pelanggan_id', $pelangganId);
            })
            ->with('pesanan.items.paket.produk')
            ->findOrFail($id);

        return view('member.invoices.show', compact('invoice'));

    }
}
