<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    use HasFactory;

    protected $table = 'ekstrakurikulers';

    protected $fillable = [
        'lembaga_id',
        'nama',
        'deskripsi',
    ];

    /** 🔗 Relasi ke Lembaga */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /** 👨‍🏫👩‍🏫 Multi Pembina (Pivot) */
    public function gurus()
    {
        return $this->belongsToMany(Guru::class, 'ekskul_gurus')
            ->withTimestamps();
    }

    /** 📊 Nilai Ekskul */
    public function nilaiEkskul()
    {
        return $this->hasMany(NilaiEkstrakurikuler::class);
    }
}
