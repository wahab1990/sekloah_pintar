<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $pelangganId = session('pelanggan_id');
        $menungguCount = Pesanan::where('pelanggan_id', session('pelanggan_id'))
            ->where('status', 'menunggu')
            ->whereHas('invoice', function ($q) {
                $q->where('status', 'menunggu');
            })
            ->count();

        $orders = Pesanan::with('invoice')
            ->where('pelanggan_id', $pelangganId)
            ->latest()->paginate(10);

        return view('member.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $pelangganId = session('pelanggan_id');

        $order = Pesanan::with('invoice')
            ->where('pelanggan_id', $pelangganId)
            ->findOrFail($id);

        return view('member.orders.show', compact('order'));
    }

    public function destroy(Pesanan $order)
    {
        if (! in_array($order->status, ['draft', 'batal'])) {
            abort(403, 'Pesanan tidak dapat dihapus');
        }

        $order->delete();

        return redirect()
            ->route('member.orders')
            ->with('success', 'Pesanan berhasil dihapus');
    }
    public function cancel(Pesanan $order)
    {
        // pastikan milik user
        if ($order->pelanggan_id !== session('pelanggan_id')) {
            abort(403);
        }

        // hanya boleh cancel saat menunggu
        if ($order->status !== 'menunggu') {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan');
        }

        DB::transaction(function () use ($order) {

            // update pesanan
            $order->update([
                'status' => 'batal',
            ]);

            // update invoice (jika ada)
            if ($order->invoice && $order->invoice->status === 'menunggu') {
                $order->invoice->update([
                    'status' => 'batal',
                ]);
            }
        });

        return redirect()
            ->route('member.orders')
            ->with('success', 'Pesanan berhasil dibatalkan');
    }
}
