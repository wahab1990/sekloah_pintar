<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentChannel extends Model
{
    protected $fillable = [
        'gateway','kode','nama','tipe','biaya_admin','is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
