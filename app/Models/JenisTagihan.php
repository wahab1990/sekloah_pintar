<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisTagihan extends Model
{
    use HasFactory;

    protected $table = 'jenis_tagihans';

    protected $fillable = [
        'nama',
        'nominal_default',
        'tipe',
        'total_cicilan',
        'deskripsi',
    ];

    /**
     * Relasi ke Tagihan (satu jenis tagihan bisa dipakai oleh banyak tagihan)
     */
    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }

    /**
     * Scope filter berdasarkan tipe tagihan
     */
    public function scopeBebas($query)
    {
        return $query->where('tipe', 'bebas');
    }

    public function scopeCicilan($query)
    {
        return $query->where('tipe', 'cicilan');
    }
}
