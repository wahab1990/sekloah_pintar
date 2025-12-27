<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukBerkas extends Model
{
    protected $table = 'produk_berkas';

    protected $fillable = [
        'produk_versi_id','nama_berkas','path','ukuran','checksum','aktif'
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function versi(): BelongsTo
    {
        return $this->belongsTo(ProdukVersi::class, 'produk_versi_id');
    }
}
