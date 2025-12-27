<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Pelanggan;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode',
        'pelanggan_id',
        'status',
        'total',
    ];

    /* =====================
     | RELATIONS
     ===================== */

    public function items()
    {
        return $this->hasMany(PesananItem::class, 'pesanan_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'pesanan_id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function hitungTotal()
    {
        $total = $this->items->sum('subtotal');
        $this->update(['total' => $total]);
        return $total;
    }
}
