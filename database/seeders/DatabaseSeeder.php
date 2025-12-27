<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CompanySettingSeeder::class,
            PaymentSettingSeeder::class,
            PaymentChannelSeeder::class,
            WhatsappSettingSeeder::class,
            ProdukSeeder::class,
        ]);
    }
}
