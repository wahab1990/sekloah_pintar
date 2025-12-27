<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhatsappSetting;

class WhatsappSettingSeeder extends Seeder
{
    public function run(): void
    {
        WhatsappSetting::updateOrCreate(
            ['provider' => 'fonnte'],
            [
                'token' => 'FONNTE_API_TOKEN',
                'sender' => 'AutoPilot',
                'delay' => 2,
                'is_active' => false,
            ]
        );
    }
}
