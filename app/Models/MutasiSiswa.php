<?php

// app/Models/MutasiSiswa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiSiswa extends Model
{
    protected $fillable = [
        'siswa_id',
        'dari_kelas_id',
        'ke_kelas_id',
        'dari_lembaga_id',
        'ke_lembaga_id',
        'jenis_mutasi',
        'tanggal_mutasi',
        'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
    public function dariKelas()
    {
        return $this->belongsTo(Kelas::class, 'dari_kelas_id');
    }
    public function keKelas()
    {
        return $this->belongsTo(Kelas::class, 'ke_kelas_id');
    }
    public function dariLembaga()
    {
        return $this->belongsTo(Lembaga::class, 'dari_lembaga_id');
    }
    public function keLembaga()
    {
        return $this->belongsTo(Lembaga::class, 'ke_lembaga_id');
    }
}
