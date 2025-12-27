<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentSetting;

class PaymentSettingSeeder extends Seeder
{
    public function run(): void
    {
        PaymentSetting::updateOrCreate(
            ['gateway' => 'midtrans'],
            [
                'environment' => 'sandbox',
                'merchant_id' => 'MIDTRANS_MERCHANT_ID',
                'server_key' => 'MIDTRANS_SERVER_KEY',
                'client_key' => 'MIDTRANS_CLIENT_KEY',
                'callback_url' => url('/midtrans/callback'),
                'return_url' => url('/payment/return'),
                'is_active' => false,
            ]
        );

        PaymentSetting::updateOrCreate(
            ['gateway' => 'tripay'],
            [
                'environment' => 'sandbox',
                'api_key' => 'TRIPAY_API_KEY',
                'private_key' => 'TRIPAY_PRIVATE_KEY',
                'merchant_id' => 'TRIPAY_MERCHANT_CODE',
                'callback_url' => url('/tripay/callback'),
                'return_url' => url('/payment/return'),
                'is_active' => false,
            ]
        );
    }
}
