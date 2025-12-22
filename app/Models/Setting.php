<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'lembaga_id',
        'nama_sekolah',
        'alamat',
        'telepon',
        'email',
        'motto',
        'logo',
        'kop_surat',
        'warna_tema',
        'nama_kepala',
        'nip_kepala',
        'ttd_kepala',
        'tahun_ajaran_aktif_id',
        'duitku_merchant_code',
        'duitku_api_key',
        'duitku_sandbox',
        'fonnte_token',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function tahunAjaranAktif()
    {
        return $this->belongsTo(\App\Models\TahunAjaran::class, 'tahun_ajaran_aktif_id');
    }
}
