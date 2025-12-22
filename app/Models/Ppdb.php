<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ppdb extends Model
{
    use HasFactory;

    protected $table = 'ppdb';

    protected $fillable = [
        'kode_pendaftaran',
        'nama_lengkap',
        'nik',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'lembaga_id',
        'alamat',
        'nama_ayah',
        'nama_ibu',
        'no_hp',
        'foto',
        'scan_kk',
        'scan_akta',
        'status',
        'catatan_seleksi',
        'qr_code',
    ];

    public function lembaga()
    {
        return $this->belongsTo(\App\Models\Lembaga::class, 'lembaga_id');
    }
}
