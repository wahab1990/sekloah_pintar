<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatans';

    protected $fillable = [
        'nama',
        'keterangan',
    ];

    /**
     * 🔗 Relasi ke Guru
     * Satu jabatan bisa memiliki banyak guru
     */
    public function gurus()
    {
        return $this->hasMany(Guru::class);
    }
}
