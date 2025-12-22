<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\TransactionItem;
use App\Models\Setting;

class FavoritController extends Controller
{
    public function index()
    {
        if (!session()->has('parent_id')) {
            return redirect()->route('ortu.login')->with('error', 'Silakan login dulu');
        }

        $setting   = Setting::first();
        $studentId = session('student_id');

        // Ambil semua item favorit, urutkan berdasarkan total quantity
        $favoriteItems = TransactionItem::selectRaw('product_id, SUM(quantity) as total_qty')
            ->whereHas('transaction', function ($q) use ($studentId) {
                $q->where('student_id', $studentId);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->paginate(10);

        return view('ortu.favorit.index', compact('setting', 'favoriteItems'));
    }
}
