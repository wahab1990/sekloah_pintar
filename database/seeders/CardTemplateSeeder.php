<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CardTemplate;

class CardTemplateSeeder extends Seeder
{
    public function run()
    {
        CardTemplate::create([
            'name' => 'Template Default Siswa',
            'type' => 'siswa',
            'front_image' => null, // Upload via Filament, atau isi path 'card_templates/front/default-siswa.png'
            'back_image' => null,
            'custom_html' => null,
            'default_settings' => json_encode(['kop_kartu' => true, 'barcode' => false, 'qrcode' => true]),
        ]);
        CardTemplate::create([
            'name' => 'Template Default Pegawai',
            'type' => 'pegawai',
            'front_image' => null, // Upload via Filament
            'back_image' => null,
            'custom_html' => null,
            'default_settings' => json_encode(['kop_kartu' => true, 'barcode' => false, 'qrcode' => true]),
        ]);
    }
}
