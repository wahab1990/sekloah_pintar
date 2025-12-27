<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use App\Models\PelangganAuth;
use Illuminate\Support\Facades\Hash;

class PelangganAuthSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggan = Pelanggan::where('no_wa', '6287782898389')->first();

        if (! $pelanggan) {
            $this->command->warn('Pelanggan dengan no WA 6287782898389 tidak ditemukan.');
            return;
        }

        PelangganAuth::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'pelanggan_id' => $pelanggan->id,
                'password' => Hash::make('123456'),
            ]
        );
    }
}
