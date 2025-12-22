<?php

namespace App\Http\Controllers\Callback;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Siswa;
use App\Models\Yayasan;
use Illuminate\Support\Facades\Log;

class TripayCallbackController extends Controller
{
    public function handle(Request $request)
    {
        $yayasan = Yayasan::first();
        $privateKey = $yayasan->tripay_private_key;

        // Validasi Signature Tripay
        $json = json_encode($request->all());
        $signature = hash_hmac('sha256', $json, $privateKey);

        if ($signature !== $request->header('X-Callback-Signature')) {
            Log::warning('⚠️ Invalid Tripay Callback Signature');
            return response()->json(['success' => false], 403);
        }

        $data = $request->input('data');
        if (!$data) return response()->json(['success' => false], 400);

        $merchantRef = $data['merchant_ref'] ?? null; // contoh: "DEP-10"
        $status = strtolower($data['status'] ?? 'pending');

        // Ambil ID deposit dari merchant_ref
        $depositId = (int) str_replace('DEP-', '', $merchantRef);

        // Pastikan deposit ditemukan berdasarkan ID
        $deposit = Deposit::where('id', $depositId)->first();

        if (!$deposit) {
            Log::warning("⚠️ Deposit ID {$depositId} TIDAK ditemukan pada DB.");
            return response()->json(['success' => false], 404);
        }

        // ✅ Jika pembayaran sukses
        if (in_array($status, ['success', 'paid'])) {

            // Hindari double update
            if ($deposit->status !== 'success') {

                $deposit->update(['status' => 'success']);

                $siswa = Siswa::find($deposit->siswa_id);
                $siswa->increment('saldo_tabungan', $deposit->amount);

                Log::info("✅ SALDO MASUK | {$siswa->nama} + Rp " . number_format($deposit->amount, 0, ',', '.'));

                // Kirim WA ke Wali
                if ($siswa->waliSantri && $yayasan->fonnte_token) {
                    $pesan = "✅ *Top-Up Berhasil*\n\n".
                             "Nama: *{$siswa->nama}*\n".
                             "Jumlah: *Rp " . number_format($deposit->amount, 0, ',', '.') . "*\n".
                             "Saldo Baru: *Rp " . number_format($siswa->saldo_tabungan, 0, ',', '.') . "*\n\n".
                             "Terima kasih 🙏";

                    \App\Helpers\Fonnte::send($siswa->waliSantri->no_hp, $pesan);
                }
            }

            return response()->json(['success' => true]);
        }

        // ❌ Jika pembayaran gagal
        $deposit->update(['status' => 'failed']);
        Log::warning("❌ Topup GAGAL untuk Deposit #{$deposit->id}");

        return response()->json(['success' => true]);
    }
}
