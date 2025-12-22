<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiswaPpdb extends Model
{
    use HasFactory;

    protected $table = 'siswa_ppdb';

    protected $fillable = [

        // =========================
        // IDENTITAS PENDAFTARAN
        // =========================
        'kode_pendaftaran',
        'wali_id',
        'lembaga_id',

        // =========================
        // IDENTITAS SISWA
        // =========================
        'nama_lengkap',
        'nik',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',

        // =========================
        // ALAMAT
        // =========================
        'alamat',
        'rt',
        'rw',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',

        // =========================
        // PENDIDIKAN
        // =========================
        'asal_sekolah',
        'kelas_tujuan',
        'jenjang',
        'tahun_masuk',

        // =========================
        // DATA AYAH
        // =========================
        'nama_ayah',
        'nik_ayah',
        'pekerjaan_ayah',
        'pendidikan_ayah',
        'penghasilan_ayah',
        'no_hp_ayah',
        'status_ayah',

        // =========================
        // DATA IBU
        // =========================
        'nama_ibu',
        'nik_ibu',
        'pekerjaan_ibu',
        'pendidikan_ibu',
        'penghasilan_ibu',
        'no_hp_ibu',
        'status_ibu',

        // =========================
        // DATA TAMBAHAN
        // =========================
        'no_kk',
        'golongan_darah',
        'tinggi_badan',
        'berat_badan',
        'catatan_kesehatan',

        // =========================
        // DOKUMEN
        // =========================
        'foto',
        'scan_kk',
        'scan_akta',
        'scan_ijazah',
        'scan_kip',
        'scan_kis',

        // =========================
        // SELEKSI PPDB
        // =========================
        'status',
        'catatan_seleksi',
        'qr_code',
        'tanggal_tes',
        'waktu_tes',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_tes'   => 'date',
        'tahun_masuk'   => 'integer',
        'tinggi_badan'  => 'integer',
        'berat_badan'   => 'integer',
    ];

    const STATUS = [
        'baru' => 'Baru',
        'proses_verifikasi' => 'Proses Verifikasi',
        'tes' => 'Tes',
        'lulus' => 'Lulus',
        'gagal' => 'Gagal',
        'daftar_ulang' => 'Daftar Ulang',
        'selesai' => 'Selesai',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->kode_pendaftaran) {
                $next = str_pad((self::max('id') + 1), 5, '0', STR_PAD_LEFT);
                $model->kode_pendaftaran = 'PPDB-' . date('Y') . '-' . $next;
            }

            if (!$model->status) {
                $model->status = 'baru';
            }
        });
    }
public function tagihans()
{
    return $this->hasMany(\App\Models\Tagihan::class, 'siswa_ppdb_id');
}

    public function wali()
    {
        return $this->belongsTo(\App\Models\WaliPpdb::class, 'wali_id');
    }

    public function lembaga()
    {
        return $this->belongsTo(\App\Models\Lembaga::class, 'lembaga_id');
    }

    public function kelas()
    {
        return $this->belongsTo(\App\Models\Kelas::class, 'kelas_tujuan');
    }

    public function asrama()
    {
        return $this->belongsTo(\App\Models\Asrama::class, 'asrama_tujuan');
    }

    /**
     * ACCESSOR
     */
    public function getAlamatLengkapAttribute()
    {
        return "{$this->alamat}, RT {$this->rt} / RW {$this->rw}, {$this->desa}, {$this->kecamatan}, {$this->kabupaten}, {$this->provinsi}";
    }
}
