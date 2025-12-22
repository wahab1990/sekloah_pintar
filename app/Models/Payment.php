<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'lembaga_id',
        'bank',
        'no_rekening',
        'atas_nama',
        'duitku_merchant_code',
        'duitku_api_key',
        'duitku_sandbox',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
}
