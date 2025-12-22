<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentTransactionController extends Controller
{
    public function index()
    {
        // Ambil siswa yang sedang login dari guard 'siswa'
        $student = Auth::guard('siswa')->user();

        if (!$student) {
            abort(403, 'Siswa tidak ditemukan.');
        }

        // Ambil transaksi milik siswa
        $transactions = Transaction::with(['items.product', 'processedBy'])
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('siswa.transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        // Ambil siswa yang sedang login dari guard 'siswa'
        $student = Auth::guard('siswa')->user();

        if (!$student) {
            abort(403, 'Siswa tidak ditemukan.');
        }

        // Ambil transaksi tertentu milik siswa
        $transaction = Transaction::with(['items.product', 'processedBy'])
            ->where('student_id', $student->id)
            ->findOrFail($id);

        return view('siswa.transactions.show', compact('transaction'));
    }

    public function invoice($id)
    {
        $student = Auth::guard('siswa')->user();

        if (!$student) {
            abort(403, 'Siswa tidak ditemukan');
        }

        $transaction = Transaction::with(['items.product', 'processedBy'])
            ->where('student_id', $student->id)
            ->findOrFail($id);

        $setting = \App\Models\Setting::first(); // ambil nama sekolah

        return view('siswa.transactions.invoice', compact('transaction', 'setting'));
    }

    public function pdf($id)
    {
        $student = Auth::guard('siswa')->user();

        if (!$student) {
            abort(403, 'Siswa tidak ditemukan');
        }

        $transaction = \App\Models\Transaction::with(['items.product', 'processedBy'])
            ->where('student_id', $student->id)
            ->findOrFail($id);

        $setting = \App\Models\Setting::first();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'siswa.transactions.pdf',
            compact('transaction', 'setting')
        )->setPaper('A5', 'portrait');

        return $pdf->download("Nota-Transaksi-{$transaction->id}.pdf");
    }

    public function struk($id)
    {
        $student = Auth::guard('siswa')->user();

        if (!$student) {
            abort(403, 'Siswa tidak ditemukan');
        }

        $transaction = \App\Models\Transaction::with(['items.product', 'processedBy'])
            ->where('student_id', $student->id)
            ->findOrFail($id);

        $setting = \App\Models\Setting::first();

        // Lebar 80mm = 226.77pt, tinggi dibuat panjang biar tidak kepotong
        $customPaper = [0, 0, 226.77, 1000];

        $pdf = Pdf::loadView('siswa.transactions.pdf_struk', compact('transaction', 'setting'))
            ->setPaper($customPaper, 'portrait');

        // Bisa pakai stream (preview) atau download
        return $pdf->stream("Struk-Transaksi-{$transaction->id}.pdf");
    }
}
