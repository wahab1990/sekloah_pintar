<?php

namespace App\Observers;

use App\Models\KasbonPegawai;
use App\Models\KasTransaksi;

class KasbonObserver
{
    public function updated(KasbonPegawai $k)
    {
        $guru    = $k->guru;
        $lembaga = $guru->lembaga;
        $yayasan = $lembaga->yayasan;

        /**
         * 1) STATUS DISETUJUI → Pencairan Kasbon = KAS KELUAR
         */
        if ($k->wasChanged('status') && $k->status === 'disetujui') {

            KasTransaksi::create([
                'yayasan_id'   => $yayasan->id,
                'lembaga_id'   => $lembaga->id,
                'tanggal'      => $k->tanggal_pengajuan,
                'tipe'         => 'keluar',
                'kategori'     => 'Kasbon Pegawai',
                'sumber'       => 'KasbonPegawai',
                'referensi_id' => $k->id,
                'deskripsi'    => "Pencairan kasbon pegawai: {$guru->nama}",
                'nominal'      => $k->jumlah,
                'metode'       => 'tunai',
                'status'       => 'disetujui',
                'dibuat_oleh'  => auth()->id(),
            ]);
        }

        /**
         * 2) STATUS SELESAI → Pegawai melunasi kasbon = KAS MASUK
         */
        if ($k->wasChanged('status') && $k->status === 'selesai') {

            $bayar = ($k->jumlah - $k->sisa);

            KasTransaksi::create([
                'yayasan_id'   => $yayasan->id,
                'lembaga_id'   => $lembaga->id,
                'tanggal'      => now()->toDateString(),
                'tipe'         => 'masuk',
                'kategori'     => 'Pelunasan Kasbon',
                'sumber'       => 'KasbonPegawai',
                'referensi_id' => $k->id,
                'deskripsi'    => "Pelunasan kasbon pegawai: {$guru->nama}",
                'nominal'      => $bayar,
                'metode'       => 'tunai',
                'status'       => 'disetujui',
                'dibuat_oleh'  => auth()->id(),
            ]);
        }
    }
}
