<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentChannel;

class PaymentChannelSeeder extends Seeder
{
    public function run(): void
    {
        $channels = [
            // MIDTRANS
            ['gateway'=>'midtrans','kode'=>'qris','nama'=>'QRIS','tipe'=>'qris','biaya_admin'=>0],
            ['gateway'=>'midtrans','kode'=>'bca_va','nama'=>'BCA Virtual Account','tipe'=>'va','biaya_admin'=>4000],
            ['gateway'=>'midtrans','kode'=>'gopay','nama'=>'GoPay','tipe'=>'ewallet','biaya_admin'=>0],

            // TRIPAY
            ['gateway'=>'tripay','kode'=>'QRIS','nama'=>'QRIS','tipe'=>'qris','biaya_admin'=>0],
            ['gateway'=>'tripay','kode'=>'BRIVA','nama'=>'BRI Virtual Account','tipe'=>'va','biaya_admin'=>4000],
            ['gateway'=>'tripay','kode'=>'BCAVA','nama'=>'BCA Virtual Account','tipe'=>'va','biaya_admin'=>4000],
            ['gateway'=>'tripay','kode'=>'OVO','nama'=>'OVO','tipe'=>'ewallet','biaya_admin'=>0],
        ];

        foreach ($channels as $c) {
            PaymentChannel::updateOrCreate(
                ['gateway'=>$c['gateway'],'kode'=>$c['kode']],
                array_merge($c, ['is_active'=>true])
            );
        }
    }
}
