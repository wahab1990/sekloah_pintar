<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::insert([
            /* =====================================================
             * 1. AUTOPILOT PENJUAL SOURCE CODE
             * ===================================================== */
            [
                'kode' => 'APS-001',
                'nama' => 'Auto Pilot Penjual Source Code',
                'kategori' => 'Bisnis Digital',
                'stack' => 'Laravel',
                'versi_stack' => 'Laravel 10 + Filament 3',
                'deskripsi_singkat' => 'Sistem otomatis penjualan source code dengan pembayaran, delivery, dan member area.',
                'deskripsi' => 'Aplikasi lengkap untuk menjual source code secara otomatis: checkout, Midtrans, invoice, delivery ZIP, member area, dan admin panel.',
                'fitur' => "- Checkout otomatis\n- Midtrans SNAP\n- Member Area\n- Delivery otomatis\n- Admin Filament\n- SaaS Ready",
                'link_demo' => 'https://demo.autopilot-app.id',

                // HARGA
                'harga' => 3500000,
                'harga_promo' => 3000000,
                'mulai_promo' => Carbon::now()->subDays(1),
                'selesai_promo' => Carbon::now()->addDays(7),

                // MODEL PENJUALAN
                'tipe_penjualan' => 'hybrid',
                'harga_bulanan' => 250000,
                'harga_tahunan' => 2500000,
                'harga_subdomain' => 350000,
                'harga_domain' => 500000,
                'biaya_setup' => 150000,

                // DELIVERY
                'delivery_type' => 'download',
                'masa_aktif_default' => 365,

                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            /* =====================================================
             * 2. APLIKASI SEKOLAH DIGITAL
             * ===================================================== */
            [
                'kode' => 'SCH-002',
                'nama' => 'Aplikasi Sekolah Digital',
                'kategori' => 'Pendidikan',
                'stack' => 'Laravel',
                'versi_stack' => 'Laravel 10 + Filament 3',
                'deskripsi_singkat' => 'Sistem sekolah digital dengan e-rapor, pembayaran, dan PPDB.',
                'deskripsi' => 'Aplikasi sekolah modern dengan fitur e-rapor, PPDB online, pembayaran SPP, tabungan siswa, dan dashboard admin.',
                'fitur' => "- PPDB Online\n- E-Rapor\n- Pembayaran SPP\n- Tabungan Siswa\n- Multi Role",
                'link_demo' => 'https://demo.sekolah-digital.id',

                'harga' => 2500000,
                'harga_promo' => null,
                'mulai_promo' => null,
                'selesai_promo' => null,

                'tipe_penjualan' => 'saas',
                'harga_bulanan' => 200000,
                'harga_tahunan' => 2000000,
                'harga_subdomain' => 300000,
                'harga_domain' => 450000,
                'biaya_setup' => 100000,

                'delivery_type' => 'provisioning',
                'masa_aktif_default' => 365,

                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            /* =====================================================
             * 3. APLIKASI CARWASH DIGITAL
             * ===================================================== */
            [
                'kode' => 'CW-003',
                'nama' => 'Aplikasi Carwash Digital',
                'kategori' => 'UMKM',
                'stack' => 'Laravel',
                'versi_stack' => 'Laravel 10 + Filament 3',
                'deskripsi_singkat' => 'Sistem carwash modern dengan antrian online dan notifikasi WhatsApp.',
                'deskripsi' => 'Aplikasi carwash digital untuk UMKM: booking online, antrian realtime, notifikasi WhatsApp, laporan keuangan.',
                'fitur' => "- Booking Online\n- Antrian Realtime\n- Notifikasi WhatsApp\n- Laporan Keuangan",
                'link_demo' => 'https://demo.carwash-digital.id',

                'harga' => 1800000,
                'harga_promo' => 1500000,
                'mulai_promo' => Carbon::now()->subDays(2),
                'selesai_promo' => Carbon::now()->addDays(10),

                'tipe_penjualan' => 'lisensi',
                'harga_bulanan' => 150000,
                'harga_tahunan' => 1500000,
                'harga_subdomain' => 250000,
                'harga_domain' => 400000,
                'biaya_setup' => 100000,

                'delivery_type' => 'akses',
                'masa_aktif_default' => 30,

                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
