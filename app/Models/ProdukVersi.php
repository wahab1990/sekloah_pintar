<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdukVersi extends Model
{
    protected $table = 'produk_versi';

    protected $fillable = [
        'produk_id','versi','tanggal_rilis','catatan_rilis','is_default'
    ];

    protected $casts = [
        'tanggal_rilis' => 'date',
        'is_default' => 'boolean',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(ProdukBerkas::class, 'produk_versi_id');
    }
}
