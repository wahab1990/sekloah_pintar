<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanKokurikuler extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_kokurikulers';

    protected $fillable = [
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'nama_kegiatan',
        'tema',
        'deskripsi',
    ];

    /*--------------------------------------------
    | 🔗 RELASI
    |--------------------------------------------*/

    // 🏫 Relasi ke lembaga (SD / SMP / Madin)
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // 📘 Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    // 🧩 Relasi ke aspek-aspek kokurikuler
    public function aspekKokurikulers()
    {
        return $this->hasMany(AspekKokurikuler::class, 'kegiatan_kokurikuler_id');
    }

    // 🧾 Relasi ke nilai-nilai kokurikuler siswa
    public function nilaiKokurikulers()
    {
        return $this->hasMany(NilaiKokurikuler::class, 'kegiatan_kokurikuler_id');
    }

    /*--------------------------------------------
    | 🧠 ACCESSOR / MUTATOR
    |--------------------------------------------*/

    // Format semester biar konsisten (huruf kapital)
    public function getSemesterAttribute($value)
    {
        return ucfirst($value);
    }

    // Format nama kegiatan otomatis (title case)
    public function setNamaKegiatanAttribute($value)
    {
        $this->attributes['nama_kegiatan'] = ucwords(strtolower($value));
    }

    // Format tema juga
    public function setTemaAttribute($value)
    {
        $this->attributes['tema'] = ucwords(strtolower($value));
    }
}
