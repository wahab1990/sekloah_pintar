<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiEkstrakurikuler extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'siswa_id',
        'guru_id',
        'ekstrakurikuler_id',
        'nilai',
        'predikat',
        'deskripsi',
    ];

    // 🔗 Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // 🔗 Relasi ke ekskul
    public function ekskul()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekstrakurikuler_id');
    }

    // 🔗 Relasi ke guru pembina
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    // 🔗 Relasi ke lembaga
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // 🔗 Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}
