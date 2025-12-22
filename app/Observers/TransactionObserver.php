<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\KasTransaksi;
use Illuminate\Support\Facades\Log;

class TransactionObserver
{
    public function created(Transaction $t)
    {
        /** ------------------------------
         *  VALIDASI DATA DASAR
         * ------------------------------ */
        $siswa = $t->siswa;
        if (!$siswa) {
            Log::error("KAS KANTIN: Transaction {$t->id} tidak punya siswa!");
            return;
        }

        $lembaga = $siswa->lembaga;
        if (!$lembaga) {
            Log::error("KAS KANTIN: Siswa {$siswa->id} tidak punya lembaga!");
            return;
        }

        $yayasan = $lembaga->yayasan;
        if (!$yayasan) {
            Log::error("KAS KANTIN: Lembaga {$lembaga->id} tidak punya yayasan!");
            return;
        }

        /** ------------------------------
         *  PROSES PEMBUATAN TRANSAKSI KAS
         * ------------------------------ */
        try {
            KasTransaksi::create([
                'yayasan_id'     => $yayasan->id,
                'lembaga_id'     => $lembaga->id,
                'tanggal'        => now(),

                // Sesuai struktur ENUM
                'tipe'           => 'masuk',      // pendapatan masuk
                'kategori'       => 'kantin',
                'sumber'         => 'kantin',

                'referensi_id'   => $t->id,
                'deskripsi'      => "Pembelian Kantin oleh {$siswa->nama}",
                'nominal'        => $t->total,

                'metode'         => 'saldo',       // sesuai ENUM kas
                'status'         => 'disetujui',   // selesai otomatis

                'dibuat_oleh'    => auth('kantin')->id(),
                'disetujui_oleh' => null,
                'bukti'          => null,
            ]);

        } catch (\Throwable $e) {

            // Log error biar tidak crash transaksi kantin utama
            Log::error("KAS KANTIN GAGAL INPUT: " . $e->getMessage(), [
                'transaction_id' => $t->id,
                'siswa'          => $siswa->id,
                'yayasan_id'     => $yayasan->id ?? null,
                'trace'          => $e->getTraceAsString(),
            ]);
        }
    }
}
