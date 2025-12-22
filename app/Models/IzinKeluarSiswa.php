<?php

// app/Models/IzinKeluarSiswa.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IzinKeluarSiswa extends Model
{
    protected $table = 'izin_keluar_siswas';

    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'alasan',
        'wali_penjemput',
        'hubungan_penjemput',
        'no_hp_penjemput',
        'waktu_keluar',
        'waktu_kembali',
        'status',
        'catatan',
        'lama_hari',
        'terlambat',
        'waktu_kembali_real',
    ];
    protected $dates = ['waktu_keluar', 'waktu_kembali'];
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
    public function logs()
    {
        return $this->hasMany(IzinLog::class, 'izin_id');
    }
}
