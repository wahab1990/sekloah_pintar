<?php

namespace App\Observers;

use App\Models\Pembayaran;
use App\Models\KasTransaksi;

class PembayaranObserver
{
    public function updated(Pembayaran $p): void
    {
        // Hanya jika status berubah & sekarang = berhasil
        if (! $p->wasChanged('status') || $p->status !== 'berhasil') {
            return;
        }

        $tagihan = $p->tagihan;
        if (! $tagihan) {
            \Log::error("Tagihan tidak ditemukan untuk pembayaran ID {$p->id}");
            return;
        }

        $siswa   = $tagihan->siswa;
        $lembaga = $siswa->lembaga;
        $yayasan = $lembaga->yayasan;

        // ================================
        // CEK: sudah tercatat di kas?
        // ================================
        $existing = KasTransaksi::where('sumber', 'Pembayaran')
            ->where('referensi_id', $p->id)
            ->first();

        if ($existing) {
            \Log::info("KasTransaksi untuk pembayaran {$p->id} sudah ada, SKIP.");
            return;
        }

        // ================================
        // SIMPAN KE KAS TRANSAKSI
        // ================================
        KasTransaksi::create([
            'yayasan_id'   => $yayasan->id,
            'lembaga_id'   => $lembaga->id,
            'tanggal'      => $p->tanggal_bayar ?? now()->toDateString(),
            'tipe'         => 'masuk', // Pembayaran = uang masuk
            'kategori'     => $tagihan->jenis,
            'sumber'       => 'Pembayaran',
            'referensi_id' => $p->id,
            'deskripsi'    => "Pembayaran {$tagihan->jenis} oleh {$siswa->nama} ({$p->metode})",
            'nominal'      => $p->jumlah,
            'metode'       => $p->metode ?? 'manual',
            'status'       => 'disetujui',
            'dibuat_oleh'  => $p->user_id ?? auth()->id(),
        ]);

        \Log::info("KasTransaksi berhasil dibuat untuk Pembayaran ID {$p->id}");
    }
}
