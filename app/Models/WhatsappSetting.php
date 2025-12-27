<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSetting extends Model
{
    protected $fillable = [
        'provider','token','sender','delay','is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function aktif(): ?self
    {
        return self::where('is_active', true)->first();
    }
}
