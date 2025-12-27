<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanySetting;

class CompanySettingSeeder extends Seeder
{
    public function run(): void
    {
        CompanySetting::updateOrCreate(
            ['is_active' => true],
            [
                'nama_perusahaan' => 'GoTech Indonesia',
                'nama_brand' => 'AutoPilot Source Code',
                'slogan' => 'Jual Source Code Tanpa Ribet',
                'email' => 'support@gotech.id',
                'no_wa' => '6281234567890',
                'telepon' => '081234567890',
                'website' => 'https://gotech.id',
                'alamat' => 'Jl. Contoh No. 123',
                'kota' => 'Jakarta',
                'provinsi' => 'DKI Jakarta',
                'kode_pos' => '10110',
                'negara' => 'Indonesia',
                'nama_legal' => 'CV GoTech Indonesia',
                'bentuk_usaha' => 'CV',
                'npwp' => '00.000.000.0-000.000',
                'pajak_aktif' => true,
                'prefix_invoice' => 'INV',
                'prefix_pesanan' => 'ORD',
                'footer_text' => '© '.date('Y').' GoTech Indonesia',
            ]
        );
    }
}
