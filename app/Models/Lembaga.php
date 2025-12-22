<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lembaga extends Model
{
    use HasFactory;

    protected $fillable = [
        'yayasan_id',
        'nama',
        'jenis',
        'logo',
        'warna_tema',
        'kepala',
        'nip_kepala',
        'ttd_kepala',
    ];

    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class);
    }
    public function guruWali()
    {
        return $this->hasMany(\App\Models\Guru::class, 'lembaga_id')
            ->where('is_wali_kelas', true);
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function gurus()
    {
        return $this->hasMany(Guru::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function mapels()
    {
        return $this->hasMany(Mapel::class);
    }

    public function kegiatanKokurikulers()
    {
        return $this->hasMany(KegiatanKokurikuler::class);
    }
    public function capaianKompetensis()
    {
        return $this->hasMany(CapaianKompetensi::class);
    }
    public function nilaiKepribadians()
    {
        return $this->hasMany(\App\Models\NilaiKepribadian::class, 'lembaga_id');
    }

    public function ekstrakurikulers()
    {
        return $this->hasMany(Ekstrakurikuler::class);
    }

    public function aspekKokurikulers()
    {
        return $this->hasMany(AspekKokurikuler::class);
    }
    public function setting()
    {
        return $this->hasOne(\App\Models\Setting::class, 'lembaga_id');
    }
    
    public function absensiSiswas()
    {
        return $this->hasMany(AbsensiSiswa::class, 'lembaga_id');
    }
}
