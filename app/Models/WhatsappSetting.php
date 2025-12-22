<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSetting extends Model
{
    protected $fillable = [
        'nama_gateway',
        'api_token',
        'sender_number',
        'aktif',
        'pesan_deposit',
        'pesan_transaksi',
        'pesan_withdraw',
    ];

    public static function getActive(): ?self
    {
        return self::where('aktif', true)->first();
    }
}
