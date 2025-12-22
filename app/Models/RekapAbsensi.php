<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapAbsensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'tahun_ajaran_id',
        'tanggal',
        'hadir',
        'terlambat',
        'izin',
        'sakit',
        'alpha',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}
