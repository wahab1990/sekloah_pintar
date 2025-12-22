<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'siswas';
    protected $guard = 'siswa';

    protected $fillable = [
        'nis',
        'nisn',
        'nik',
        'pin',
        'nama',
        'jenjang',
        'lembaga_id',
        'kelas_id',
        'asrama_id',
        'wali_id',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'golongan_darah',
        'tinggi_badan',
        'berat_badan',
        'alamat',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'no_hp',
        'nama_ayah',
        'pekerjaan_ayah',
        'nama_ibu',
        'pekerjaan_ibu',
        'foto',
        'no_kk', 'nik_ayah', 'nik_ibu',
    'pendidikan_ayah', 'pendidikan_ibu',
    'penghasilan_ayah', 'penghasilan_ibu',
    'no_hp_ayah', 'no_hp_ibu',
    'status_ayah', 'status_ibu',
        'saldo_tabungan',
        'status',
        'tahun_masuk',
        'scan_kk',
        'scan_akta',
        'scan_ijazah',
        'scan_kip',
        'scan_kis',
        'kartu_keluarga_nomor',
        'catatan_kesehatan',
        'password',
    ];
    protected $casts    = [
        'password' => 'hashed',
        'tanggal_lahir' => 'date',
        'saldo_tabungan' => 'decimal:2',
    ];
// app/Models/Siswa.php

public function mutasis()
{
    return $this->hasMany(MutasiSiswa::class);
}

    protected $hidden = ['password'];

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
    public function setPinAttribute($value)
    {
        if ($value && !\Illuminate\Support\Str::startsWith($value, '$2y$')) {
            $this->attributes['pin'] = bcrypt($value);
        } else {
            $this->attributes['pin'] = $value;
        }
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdraws()
    {
        return $this->hasMany(Withdraw::class);
    }
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
    public function waliKelas()
    {
        return $this->kelas?->guru;
    }

    public function nilaiKepribadians()
    {
        return $this->hasMany(NilaiKepribadian::class, 'siswa_id');
    }
    public function asrama()
    {
        return $this->belongsTo(\App\Models\Asrama::class);
    }
    public function guruTahfidz()
    {
        return $this->belongsToMany(Guru::class, 'guru_siswa_tahfidz')
            ->withPivot(['target', 'tanggal', 'catatan'])
            ->withTimestamps();
    }

    public function tahfidzSantri()
    {
        return $this->belongsToMany(
            Guru::class,
            'guru_siswa_tahfidz',
            'siswa_id',
            'guru_id'
        )->withTimestamps();
    }

    // 🔥 alias supaya Filament nggak error lagi
    public function gurus()
    {
        return $this->tahfidzGurus();
    }

    public function wali()
    {
        return $this->belongsTo(WaliSantri::class, 'wali_id');
    }
    public function nilaiKokurikuler()
    {
        return $this->hasMany(NilaiKokurikuler::class);
    }

    public function nilaiMadin()
    {
        return $this->hasMany(NilaiMadin::class);
    }

    public function nilaiSmp()
    {
        return $this->hasMany(NilaiSmp::class);
    }

    public function absensiRapor()
    {
        return $this->hasOne(AbsensiSiswa::class, 'siswa_id');
    }
    public function deskripsiKokurikuler()
    {
        return $this->hasOne(\App\Models\DeskripsiKokurikuler::class);
    }
    public function catatanPelanggaran()
    {
        return $this->hasMany(CatatanPelanggaran::class);
    }

    public function totalPelanggaran()
    {
        return $this->catatanPelanggaran()->sum('poin');
    }

    public function getNamaKelasAttribute()
    {
        return $this->kelas->nama_kelas ?? '-';
    }

    public function getNamaAsramaAttribute()
    {
        return $this->asrama->nama_asrama ?? '-';
    }

    public function getNamaWaliAttribute()
    {
        return $this->wali->nama ?? '-';
    }
    public function tagihans()
    {
        return $this->hasMany(Tagihan::class);
    }
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    public function absensiHarian()
    {
        return $this->hasMany(AbsensiHarianSiswa::class);
    }

    public function absensiRekap()
    {
        return $this->hasMany(AbsensiSiswa::class);
    }

    // Siswa.php
    public function prestasi()
    {
        return $this->hasMany(CatatanPrestasi::class);
    }
    public function pelanggaran()
    {
        return $this->hasMany(CatatanPelanggaran::class);
    }
    public function izin()
    {
        return $this->hasMany(IzinKeluarSiswa::class);
    }
}
