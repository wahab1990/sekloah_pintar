<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Invoice;

class FrontController extends Controller
{
    public function home()
    {
        return view('front.home', [
            'produk' => Produk::where('aktif', true)->get(),
        ]);
    }

    public function invoice(Invoice $invoice)
    {
        return view('front.invoice', compact('invoice'));
    }
}
