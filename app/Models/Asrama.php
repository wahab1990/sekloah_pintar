<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asrama extends Model
{
    protected $fillable = [
        'lembaga_id',
        'nama_asrama',
        'kapasitas',
        'catatan',
        'pembina_id', // ✅ WAJIB ditambahkan
    ];

    public function lembaga()
    {
        return $this->belongsTo(\App\Models\Lembaga::class);
    }

    // ✅ RELASI PEMBINA HARUS BEGINI
    public function pembina()
    {
        return $this->belongsTo(\App\Models\Guru::class, 'pembina_id');
    }

    // ✅ Relasi Siswa (untuk jumlah)
    public function siswas()
    {
        return $this->hasMany(\App\Models\Siswa::class);
    }
}
