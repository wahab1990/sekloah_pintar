<?php

namespace Database\Seeders;
use App\Models\CardSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CardSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    CardSetting::create([
        'type' => 'siswa',
        'template_id' => 1, // pastikan id 1 template siswa
        'kop_kartu' => true,
        'barcode' => false,
        'qrcode' => true,
    ]);
}
}
