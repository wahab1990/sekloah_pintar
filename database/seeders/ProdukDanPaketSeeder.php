<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\ProdukPaket;

class ProdukDanPaketSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * ==========================================
         * PRODUK 1 — SISTEM AKADEMIK (LANGGANAN SAAS)
         * ==========================================
         */
        $akademik = Produk::create([
            'kode' => 'PROD-AKADEMIK',
            'nama' => 'Sistem Akademik Sekolah',
            'kategori' => 'Pendidikan',
            'stack' => 'Laravel + MySQL',
            'versi_stack' => 'Laravel 11',
            'deskripsi_singkat' => 'Aplikasi manajemen akademik sekolah berbasis web.',
            'deskripsi' => 'Sistem Akademik Sekolah membantu pengelolaan data siswa, guru, nilai, absensi, dan laporan akademik secara terintegrasi.',
            'fitur' => '- Manajemen Siswa\n- Manajemen Guru\n- Nilai & Rapor\n- Absensi\n- Dashboard',
            'link_demo' => 'https://demo.example.com/akademik',
            'delivery_type' => 'saas',
            'tipe_penjualan' => 'langganan',
            'masa_aktif_default' => 30,
            'aktif' => true,
        ]);

        ProdukPaket::insert([
            [
                'produk_id' => $akademik->id,
                'kode' => 'AKAD-LANG-BLN',
                'nama' => 'Langganan Bulanan',
                'jenis' => 'langganan',
                'periode' => 'bulanan',
                'harga' => 150000,
                'biaya_setup' => 0,
                'deskripsi' => 'Akses penuh aplikasi akademik dengan sistem langganan bulanan.',
                'masa_aktif' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'produk_id' => $akademik->id,
                'kode' => 'AKAD-LANG-THN',
                'nama' => 'Langganan Tahunan',
                'jenis' => 'langganan',
                'periode' => 'tahunan',
                'harga' => 1500000,
                'biaya_setup' => 0,
                'deskripsi' => 'Akses penuh aplikasi akademik dengan sistem langganan tahunan.',
                'masa_aktif' => 365,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /**
         * ==========================================
         * PRODUK 2 — SISTEM AKADEMIK CUSTOM (SEWA)
         * ==========================================
         */
        $akademikCustom = Produk::create([
            'kode' => 'PROD-AKADEMIK-CUSTOM',
            'nama' => 'Sistem Akademik Custom',
            'kategori' => 'Pendidikan',
            'stack' => 'Laravel + MySQL',
            'versi_stack' => 'Laravel 11',
            'deskripsi_singkat' => 'Sistem akademik dengan penyesuaian fitur sesuai kebutuhan.',
            'deskripsi' => 'Solusi akademik custom untuk sekolah yang membutuhkan fitur khusus sesuai SOP masing-masing.',
            'fitur' => '- Custom Modul\n- Integrasi Data\n- Support Teknis',
            'link_demo' => null,
            'delivery_type' => 'saas',
            'tipe_penjualan' => 'sewa',
            'masa_aktif_default' => 30,
            'aktif' => true,
        ]);

        ProdukPaket::insert([
            [
                'produk_id' => $akademikCustom->id,
                'kode' => 'AKAD-SEWA-BLN',
                'nama' => 'Sewa Bulanan (Custom)',
                'jenis' => 'sewa',
                'periode' => 'bulanan',
                'harga' => 300000,
                'biaya_setup' => 2500000,
                'deskripsi' => 'Sewa sistem akademik custom dengan biaya setup satu kali.',
                'masa_aktif' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'produk_id' => $akademikCustom->id,
                'kode' => 'AKAD-SEWA-THN',
                'nama' => 'Sewa Tahunan (Custom)',
                'jenis' => 'sewa',
                'periode' => 'tahunan',
                'harga' => 3000000,
                'biaya_setup' => 2500000,
                'deskripsi' => 'Sewa sistem akademik custom dengan pembayaran tahunan.',
                'masa_aktif' => 365,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /**
         * ==========================================
         * PRODUK 3 — SOURCE CODE (BELI PUTUS)
         * ==========================================
         */
        $sourceCode = Produk::create([
            'kode' => 'PROD-AKADEMIK-SOURCE',
            'nama' => 'Sistem Akademik (Source Code)',
            'kategori' => 'Pendidikan',
            'stack' => 'Laravel',
            'versi_stack' => 'Laravel 11',
            'deskripsi_singkat' => 'Pembelian source code sistem akademik (full ownership).',
            'deskripsi' => 'Cocok untuk institusi yang ingin memiliki dan mengelola aplikasi sendiri.',
            'fitur' => '- Full Source Code\n- Dokumentasi\n- Instalasi Awal',
            'link_demo' => null,
            'delivery_type' => 'source_code',
            'tipe_penjualan' => 'lepas',
            'masa_aktif_default' => null,
            'aktif' => true,
        ]);

        ProdukPaket::create([
            'produk_id' => $sourceCode->id,
            'kode' => 'AKAD-BELI-PUTUS',
            'nama' => 'Beli Putus (Source Code)',
            'jenis' => 'lepas',
            'periode' => null,
            'harga' => 15000000,
            'biaya_setup' => 0,
            'deskripsi' => 'Pembelian satu kali termasuk source code dan hak milik penuh.',
            'masa_aktif' => null,
            'is_active' => true,
        ]);
    }
}
