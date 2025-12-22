<?php

namespace App\Observers;

use App\Models\GajiPegawai;
use App\Models\KasTransaksi;

class GajiPegawaiObserver
{
    public function saving(GajiPegawai $gaji)
    {
        $gaji->periode = sprintf('%04d-%02d', $gaji->tahun, $gaji->bulan);

        if (method_exists($gaji, 'hitungTotalGaji')) {
            $gaji->total_gaji_bersih = $gaji->hitungTotalGaji();
        }
    }

    public function updated(GajiPegawai $gaji)
    {
        // Bikin transaksi HANYA ketika status berubah menjadi lunas
        if (
            $gaji->getOriginal('status_pembayaran') !== 'lunas' &&
            $gaji->status_pembayaran === 'lunas'
        ) {

            $guru    = $gaji->guru;
            $lembaga = $guru->lembaga;
            $yayasan = $lembaga->yayasan;

            // =============================
            // CEK: sudah pernah dibuat?
            // =============================
            $exist = KasTransaksi::where('sumber', 'GajiPegawai')
                ->where('referensi_id', $gaji->id)
                ->exists();

            if ($exist) {
                return; // STOP — agar tidak double
            }

            // =============================
            // INSERT KAS KELUAR
            // =============================
            KasTransaksi::create([
                'yayasan_id'    => $yayasan->id,
                'lembaga_id'    => $lembaga->id,
                'tanggal'       => $gaji->tanggal_gajian,
                'tipe'          => 'keluar',
                'kategori'      => 'Gaji Pegawai',
                'sumber'        => 'GajiPegawai',
                'referensi_id'  => $gaji->id,
                'deskripsi'     => 'Pembayaran gaji: ' . $guru->nama,
                'nominal'       => $gaji->total_gaji_bersih,
                'metode'        => $gaji->metode_bayar ?? 'tunai',
                'status'        => 'disetujui',
                'dibuat_oleh'   => auth()->id(),
                'disetujui_oleh'=> null,
            ]);
        }
    }
}
