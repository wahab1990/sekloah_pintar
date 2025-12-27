<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::updateOrCreate(
            ['no_wa' => '6287782898389'],
            [
                'nama'  => 'Pelanggan Demo',
                'email' => 'demo@pelanggan.id',
                'perusahaan' => 'Demo Company',
                'kota' => 'Sumenep',
                'catatan' => 'Seeder pelanggan awal (087782898389).',
            ]
        );
    }
}
