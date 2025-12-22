<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapAbsensiSiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'total_hadir',
        'total_terlambat',
        'total_izin',
        'total_sakit',
        'total_alpha',
        'persentase_kehadiran',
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
        return $this->belongsTo(TahunAjaran::class);
    }
}
