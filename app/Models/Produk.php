<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'stack',
        'versi_stack',
        'deskripsi_singkat',
        'deskripsi',
        'fitur',
        'link_demo',
        'delivery_type',
        'tipe_penjualan',
        'masa_aktif_default',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /* =====================
     | RELATIONS
     ===================== */

    // Produk punya banyak paket layanan
    public function paket()
    {
        return $this->hasMany(ProdukPaket::class);
    }

    /* =====================
     | SCOPES
     ===================== */

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
