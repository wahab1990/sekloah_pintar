<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\{Tagihan, Pembayaran, Setting, Deposit, Siswa};

class DuitkuCallbackController extends Controller
{
    public function handle(Request $request)
    {
        Log::info("📩 Callback DUITKU Masuk:", $request->all());

        $setting = \App\Models\Yayasan::first(); // ✅ Mengambil konfigurasi dari tabel yayasans

        $merchantCode    = $request->merchantCode ?? null;
        $merchantOrderId = $request->merchantOrderId ?? null;
        $amount          = $request->amount ?? null;
        $signature       = $request->signature ?? null;

        // ✅ Validasi signature
        $expectedSignature = md5($merchantCode . $merchantOrderId . $setting->duitku_api_key);
        if ($signature !== $expectedSignature) {
            Log::warning("❌ Signature Tidak Valid");
            return response()->json(['success' => false], 403);
        }

        // ✅ 1) **JIKA TRANSAKSI TOPUP KANTIN**
        if (str_starts_with($merchantOrderId, "TOPUP-")) {

            $deposit = Deposit::where('reference', $merchantOrderId)->first();

            if (!$deposit) {
                Log::warning("⚠️ Deposit Tidak Ditemukan ($merchantOrderId)");
                return response()->json(['success' => false], 404);
            }

            if ($deposit->status !== 'success') {
                $deposit->update(['status' => 'success']);

                // Tambah saldo siswa
                if ($deposit->siswa) {
                    $deposit->siswa->increment('saldo_tabungan', $deposit->amount);
                }
            }

            Log::info("✅ Top Up Berhasil: Saldo siswa bertambah Rp " . $deposit->amount);
            return response()->json(['success' => true], 200);
        }

        // ✅ 2) **JIKA PEMBAYARAN TAGIHAN**
        $pembayaran = Pembayaran::where('kode_transaksi', $merchantOrderId)->first();
        if (!$pembayaran) {
            Log::warning("⚠️ Pembayaran Tidak Ditemukan ($merchantOrderId)");
            return response()->json(['success' => false], 404);
        }

        $tagihan = $pembayaran->tagihan;
        $statusCode = strtoupper($request->statusCode ?? '');

        if ($statusCode == "00") {
            // Pembayaran LUNAS
            $pembayaran->update([
                'status' => 'lunas',
                'tanggal_bayar' => now(),
            ]);
            $tagihan->update(['status' => 'Lunas']);

            Log::info("✅ Pembayaran Tagihan LUNAS: {$tagihan->kode_tagihan}");
        }

        return response()->json(['success' => true], 200);
    }
}
