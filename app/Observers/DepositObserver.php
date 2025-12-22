<?php

namespace App\Observers;

use App\Models\Deposit;
use App\Models\KasTransaksi;

class DepositObserver
{
    public function updated(Deposit $d): void
    {
        // Hanya eksekusi jika status baru = success
        if (! $d->wasChanged('status') || $d->status !== 'success') {
            return;
        }

        $siswa   = $d->siswa;
        $lembaga = $siswa->lembaga;
        $yayasan = $lembaga->yayasan;

        // ============================================================
        // 🔍 CEK APAKAH TRANSAKSI SUDAH ADA? (Anti-Duplikasi)
        // ============================================================
        $cek = KasTransaksi::where('sumber', 'Deposit')
            ->where('referensi_id', $d->id)
            ->where('tipe', 'masuk')
            ->first();

        if ($cek) {
            // Sudah pernah diinput → stop
            return;
        }

        // ============================================================
        // 💰 1) Buat transaksi KAS MASUK (1 kali saja)
        // ============================================================
        KasTransaksi::create([
            'yayasan_id'   => $yayasan->id,
            'lembaga_id'   => $lembaga->id,
            'tanggal'      => $d->created_at,
            'tipe'         => 'masuk',
            'kategori'     => 'Deposit Siswa',
            'sumber'       => 'Deposit',
            'referensi_id' => $d->id,
            'deskripsi'    => "Deposit siswa {$siswa->nama}",
            'nominal'      => $d->amount,
            'metode'       => 'qris',
            'status'       => 'disetujui',
            'dibuat_oleh'  => auth()->id(),
        ]);

        // ============================================================
        // 🏦 2) Tambah saldo siswa (jika belum diproses sebelumnya)
        // ============================================================
        $siswa->increment('saldo_tabungan', $d->amount);
    }
}
