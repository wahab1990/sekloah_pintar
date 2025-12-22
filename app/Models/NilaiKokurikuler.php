<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiKokurikuler extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'siswa_id',
        'aspek_kokurikuler_id',
        'nilai',
        'predikat',
        'deskripsi',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function aspekKokurikuler()
    {
        return $this->belongsTo(AspekKokurikuler::class, 'aspek_kokurikuler_id');
    }

    public function kegiatanKokurikuler()
    {
        return $this->belongsTo(KegiatanKokurikuler::class, 'kegiatan_kokurikuler_id');
    }

    public function kegiatan()
    {
        return $this->hasOneThrough(
            KegiatanKokurikuler::class,
            AspekKokurikuler::class,
            'id', // Foreign key on AspekKokurikuler
            'id', // Foreign key on KegiatanKokurikuler
            'aspek_kokurikuler_id', // Local key on NilaiKokurikuler
            'kegiatan_kokurikuler_id' // Local key on AspekKokurikuler
        );
    }
}
