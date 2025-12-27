<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TemplatePesan;

class TemplatePesanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode' => 'LEAD_BARU',
                'judul' => 'Lead Baru Masuk',
                'isi' => "Halo {nama}, terima kasih sudah tertarik.\nProduk: {produk}\nSilakan cek demo: {demo}\nHarga: {harga}\nJika ingin langsung order, saya buatkan invoice ya.",
            ],
            [
                'kode' => 'INVOICE_BUAT',
                'judul' => 'Invoice Dibuat',
                'isi' => "Halo {nama}, ini invoice Anda: {nomor_invoice}\nTotal: {total}\nLink bayar: {payment_url}\nJika sudah bayar, balas 'SUDAH BAYAR'.",
            ],
            [
                'kode' => 'PAID',
                'judul' => 'Pembayaran Berhasil',
                'isi' => "Terima kasih {nama}, pembayaran sudah kami terima.\nBerikut link download (expired): {link_download}\nJika butuh bantuan instalasi, kabari ya.",
            ],
            [
                'kode' => 'FOLLOWUP',
                'judul' => 'Follow-up',
                'isi' => "Halo {nama}, follow-up untuk {produk}.\nApakah ingin saya bantu buatkan invoice atau ada pertanyaan?",
            ],
        ];

        foreach ($data as $row) {
            TemplatePesan::updateOrCreate(['kode' => $row['kode']], $row);
        }
    }
}
