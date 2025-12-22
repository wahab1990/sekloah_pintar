<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentChannel extends Model
{
    protected $fillable = [
        'code', 'name', 'image', 'fee_type', 'fee_value', 'aktif'
    ];
}
