<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapels';

    protected $fillable = [
        'lembaga_id',
        'kode_mapel',
        'nama_mapel',
    ];

    protected $guarded = ['id'];

    /** 🔗 Relasi ke Lembaga */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /** 👨‍🏫 Banyak Guru Mengajar Mapel */
    public function guru()
{
    return $this->belongsTo(Guru::class);
}

public function kelas()
{
    return $this->belongsToMany(Kelas::class, 'guru_mapel_kelas', 'mapel_id', 'kelas_id')
        ->withTimestamps();
}

    /** 📊 Nilai per jenjang */
    public function nilaiSd()
    {
        return $this->hasMany(NilaiSd::class);
    }

    public function nilaiSmp()
    {
        return $this->hasMany(NilaiSmp::class);
    }

    public function nilaiMadin()
    {
        return $this->hasMany(NilaiMadin::class);
    }

    /** 🧩 Helper */
    public function getNamaGuruAttribute(): string
    {
        return optional($this->gurus->first())->nama ?? '-';
    }
}
