<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\Yayasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TripayCallbackController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('TRIPAY CALLBACK RECEIVED', $request->all());

        $yayasan = Yayasan::first();

        $json = json_encode($request->all());
        $signature = hash_hmac('sha256', $json, $yayasan->tripay_private_key);

        // ✅ Verifikasi Signature
        if ($request->header('x-callback-signature') !== $signature) {
            Log::warning('Tripay Signature Invalid');
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        // ✅ Pastikan tipe callback benar
        if ($request->header('x-callback-event') !== 'payment_status') {
            Log::warning('Tripay Callback Bukan Payment Status');
            return response()->json(['error' => 'Invalid callback type'], 400);
        }

        $reference = $request->reference;

        // Ambil pembayaran berdasarkan merchant_ref (disimpan di kolom bukti)
        $pembayaran = Pembayaran::where('bukti', $reference)->first();
        if (!$pembayaran) {
            Log::warning('Pembayaran tidak ditemukan untuk reference: ' . $reference);
            return response()->json(['error' => 'Payment not found'], 404);
        }

        // Ambil tagihan terkait
        $tagihan = Tagihan::find($pembayaran->tagihan_id);

        // ✅ Kalau pembayaran sudah sukses sebelumnya — tidak diproses ulang
        if ($pembayaran->status === 'success') {
            return response()->json(['success' => true]);
        }

        // ✅ Jika status dari Tripay adalah PAID → update database
        if ($request->status === 'PAID') {

            $pembayaran->update(['status' => 'success']);

            // Tambahkan nilai pembayaran ke tagihan
            $tagihan->dibayar += $pembayaran->jumlah;

            // Tentukan status tagihan
            $tagihan->status = $tagihan->dibayar >= $tagihan->jumlah ? 'lunas' : 'cicilan';
            $tagihan->save();

            Log::info('PEMBAYARAN BERHASIL Diproses ✅', [
                'tagihan' => $tagihan->id,
                'dibayar' => $tagihan->dibayar,
                'status' => $tagihan->status,
            ]);
            \App\Services\WhatsappService::sendPaymentMessage(
                $tagihan->siswa,
                $tagihan->jenisTagihan->nama_jenis ?? $tagihan->jenis,
                $pembayaran->total_bayar,
                'berhasil'
            );

            return response()->json(['success' => true]);
        }

        // ✅ Jika expired / canceled
        if (in_array($request->status, ['FAILED', 'EXPIRED', 'CANCELED'])) {
            $pembayaran->update(['status' => 'failed']);
        }

        return response()->json(['success' => true]);
    }
}
