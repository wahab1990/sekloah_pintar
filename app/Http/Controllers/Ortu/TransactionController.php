<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Setting;

class TransactionController extends Controller
{
    public function show($id)
    {
        if (!session()->has('parent_id')) {
            return redirect()->route('ortu.login')->with('error', 'Silakan login dulu');
        }

        $setting = Setting::first();
        $transaction = Transaction::with(['canteen', 'items.product'])
            ->where('id', $id)
            ->where('student_id', session('student_id'))
            ->firstOrFail();

        return view('ortu.riwayat.show', compact('setting', 'transaction'));
    }
}
