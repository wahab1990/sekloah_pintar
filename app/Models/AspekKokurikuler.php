<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AspekKokurikuler extends Model
{
    use HasFactory;

    protected $table = 'aspek_kokurikulers';

    protected $fillable = [
        'lembaga_id',
        'kegiatan_kokurikuler_id',
        'tahun_ajaran_id',
        'semester',
        'nama_aspek',
        'deskripsi',
    ];

    /*--------------------------------------------
    | 🔗 RELASI
    |--------------------------------------------*/

    // 🏫 Relasi ke lembaga
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // 🧩 Relasi ke kegiatan kokurikuler (misal Projek P5)
    public function kegiatanKokurikuler()
    {
        return $this->belongsTo(KegiatanKokurikuler::class, 'kegiatan_kokurikuler_id');
    }
    // 📘 Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    // 🧾 Relasi ke nilai-nilai yang diberikan untuk aspek ini
    public function nilaiKokurikuler()
    {
        return $this->hasMany(NilaiKokurikuler::class, 'aspek_kokurikuler_id');
    }

    /*--------------------------------------------
    | 🧠 ACCESSOR / MUTATOR (opsional)
    |--------------------------------------------*/

    // Format semester jadi huruf kapital otomatis
    public function getSemesterAttribute($value)
    {
        return ucfirst($value);
    }

    // Normalisasi nama_aspek biar rapi
    public function setNamaAspekAttribute($value)
    {
        $this->attributes['nama_aspek'] = ucwords(strtolower($value));
    }
}
