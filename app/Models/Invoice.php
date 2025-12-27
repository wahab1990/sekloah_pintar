<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoice';

    protected $fillable = [
        'nomor',
        'pesanan_id',
        'status',
        'jumlah',
        'fee',
        'total_bayar',
        'jatuh_tempo',
        'payment_url',
        'catatan',
    ];
    protected $casts = [
        'jatuh_tempo' => 'datetime',
    ];
    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}
