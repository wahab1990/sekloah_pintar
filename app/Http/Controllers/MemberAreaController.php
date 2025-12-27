<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\ProdukBerkas;

class MemberAreaController extends Controller
{
    public function dashboard()
    {
        return view('member.dashboard');
    }

    public function invoice()
    {
        return view('member.invoice-list', [
            'invoices' => Invoice::whereHas('pesanan', fn($q) =>
                $q->where('pelanggan_id', session('pelanggan_id'))
            )->get(),
        ]);
    }

    public function download()
    {
        return view('member.download');
    }
}
