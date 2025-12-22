<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahfidzTarget extends Model
{
    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'tahun_ajaran_id',
        'target_juz',
        'target_periode',
        'mulai',
        'selesai',
        'progress_juz',
        'total_setoran',
        'total_ayat',
        'status',
        'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'berjalan');
    }
}
