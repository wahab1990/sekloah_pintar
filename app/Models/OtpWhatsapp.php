<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpWhatsapp extends Model
{
    protected $table = 'otp_whatsapp';
    protected $guarded = [];
    protected $fillable = ['no_wa', 'otp', 'expired_at', 'is_used'];

    protected $casts = [
        'expired_at' => 'datetime',
        'is_used' => 'boolean',
    ];
}
