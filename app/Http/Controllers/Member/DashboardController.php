<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));

        $totalOrders = Pesanan::where('pelanggan_id', $pelanggan->id)->count();
        $totalInvoices = Invoice::whereHas('pesanan', fn($q) => $q->where('pelanggan_id', $pelanggan->id))->count();

        $recentInvoices = Invoice::whereHas('pesanan', fn($q) => $q->where('pelanggan_id', $pelanggan->id))
            ->latest()->take(5)->get();

        return view('member.dashboard', compact('pelanggan','totalOrders','totalInvoices','recentInvoices'));
    }
}
