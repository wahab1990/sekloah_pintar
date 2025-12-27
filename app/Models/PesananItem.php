<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PesananItem extends Model
{
    use HasFactory;

    protected $table = 'pesanan_item';

    protected $fillable = [
        'pesanan_id',
        'produk_paket_id',
        'harga',
        'qty',
        'subtotal',
    ];

    /* =====================
     | RELATIONS
     ===================== */

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function paket()
    {
        return $this->belongsTo(ProdukPaket::class, 'produk_paket_id');
    }

    /* =====================
     | EVENTS
     ===================== */

    protected static function booted()
    {
        static::saving(function ($item) {
            $item->subtotal = $item->harga * $item->qty;
        });
    }
}
