<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'gateway','environment','server_key','client_key',
        'merchant_id','api_key','private_key',
        'callback_url','return_url','is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function aktif(string $gateway): ?self
    {
        return self::where('gateway', $gateway)
            ->where('is_active', true)
            ->first();
    }
}
