<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $guarded = [];
    protected $fillable = [
        'nama',
        'email',
        'no_wa',
        'perusahaan',
        'kota',
        'catatan'
    ];
    public function auth()
    {
        return $this->hasOne(PelangganAuth::class, 'pelanggan_id');
    }

    public function lead(): HasMany
    {
        return $this->hasMany(Lead::class, 'pelanggan_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'pelanggan_id');
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'pelanggan_id');
    }
}
