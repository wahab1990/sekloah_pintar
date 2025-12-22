<?php

namespace App\Helpers;

use App\Services\JurnalService;

class JurnalHelper
{
    /**
     * ============================================================
     * 1) KAS MASUK
     * Contoh: pembayaran SPP, uang masuk bank, deposit, topup
     * ============================================================
     */
    public static function kasMasuk(array $data)
    {
        return JurnalService::buat([
            'jenis'         => $data['jenis'],         // spp, deposit, kantin, dll
            'referensi_id'  => $data['referensi_id'],
            'lembaga_id'    => $data['lembaga_id'],
            'tanggal'       => $data['tanggal'] ?? now()->toDateString(),
            'keterangan'    => $data['keterangan'] ?? '-',
        ], [
            [
                'account_id' => $data['akun_kas'],       // kas/bank
                'debit'      => $data['jumlah'],
                'kredit'     => 0,
            ],
            [
                'account_id' => $data['akun_pendapatan'], // pendapatan
                'debit'      => 0,
                'kredit'     => $data['jumlah'],
            ],
        ]);
    }


    /**
     * ============================================================
     * 2) KAS KELUAR
     * Contoh: pembayaran gaji, pembelian ATK, bayar listrik
     * ============================================================
     */
    public static function kasKeluar(array $data)
    {
        return JurnalService::buat([
            'jenis'         => $data['jenis'], // gaji, pengeluaran
            'referensi_id'  => $data['referensi_id'],
            'lembaga_id'    => $data['lembaga_id'],
            'tanggal'       => $data['tanggal'] ?? now()->toDateString(),
            'keterangan'    => $data['keterangan'] ?? '-',
        ], [
            [
                'account_id' => $data['akun_beban'],     // beban gaji, beban atk, dll
                'debit'      => $data['jumlah'],
                'kredit'     => 0,
            ],
            [
                'account_id' => $data['akun_kas'],       // kas berkurang
                'debit'      => 0,
                'kredit'     => $data['jumlah'],
            ],
        ]);
    }


    /**
     * ============================================================
     * 3) PEMBAYARAN GAJI PEGAWAI
     * ============================================================
     */
    public static function gajiPegawai(array $data)
    {
        return JurnalService::buat([
            'jenis'         => 'gaji',
            'referensi_id'  => $data['gaji_id'],
            'lembaga_id'    => $data['lembaga_id'],
            'tanggal'       => $data['tanggal'],
            'keterangan'    => 'Pembayaran gaji pegawai: ' . $data['nama_guru'],
        ], [
            [
                'account_id' => 5101,                     // Beban Gaji
                'debit'      => $data['jumlah'],
                'kredit'     => 0,
            ],
            [
                'account_id' => 1101,                     // Kas Besar
                'debit'      => 0,
                'kredit'     => $data['jumlah'],
            ],
        ]);
    }


    /**
     * ============================================================
     * 4) KASBON PEGAWAI
     * ============================================================
     */
    public static function kasbon(array $data)
    {
        return JurnalService::buat([
            'jenis'         => 'kasbon',
            'referensi_id'  => $data['kasbon_id'],
            'lembaga_id'    => $data['lembaga_id'],
            'tanggal'       => $data['tanggal'],
            'keterangan'    => 'Kasbon pegawai: ' . $data['nama_guru'],
        ], [
            [
                'account_id' => 2102,                      // Utang Kasbon Pegawai
                'debit'      => $data['jumlah'],
                'kredit'     => 0,
            ],
            [
                'account_id' => 1101,                      // Kas
                'debit'      => 0,
                'kredit'     => $data['jumlah'],
            ],
        ]);
    }


    /**
     * ============================================================
     * 5) TRANSAKSI KANTIN (Pembelian Siswa)
     * ============================================================
     */
    public static function kantin(array $data)
    {
        return JurnalService::buat([
            'jenis'         => 'kantin',
            'referensi_id'  => $data['transaksi_id'],
            'lembaga_id'    => $data['lembaga_id'],
            'tanggal'       => $data['tanggal'],
            'keterangan'    => 'Transaksi kantin siswa',
        ], [
            [
                'account_id' => 1202,                       // Piutang Kantin
                'debit'      => $data['jumlah'],
                'kredit'     => 0,
            ],
            [
                'account_id' => 4201,                       // Pendapatan Kantin
                'debit'      => 0,
                'kredit'     => $data['jumlah'],
            ],
        ]);
    }
}
