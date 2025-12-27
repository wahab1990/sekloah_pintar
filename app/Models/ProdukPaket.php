<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProdukPaket extends Model
{
    use HasFactory;

    protected $table = 'produk_paket';

    protected $fillable = [
        'produk_id',
        'kode',
        'nama',
        'jenis',        // langganan | sewa | lepas
        'periode',      // bulanan | tahunan | null
        'harga',
        'biaya_setup',
        'deskripsi',
        'masa_aktif',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* =====================
     | RELATIONS
     ===================== */

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    /* =====================
     | SCOPES
     ===================== */

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    /* =====================
     | ACCESSORS
     ===================== */

    // Total harga (harga + setup jika ada)
    public function getTotalHargaAttribute()
    {
        return $this->harga + ($this->biaya_setup ?? 0);
    }
}
