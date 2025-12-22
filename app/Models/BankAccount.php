<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = [
        'yayasan_id',
        'lembaga_id',
        'bank_name',
        'bank_code',
        'account_number',
        'account_name',
        'is_active',
        'keterangan',
    ];

    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class);
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
}
