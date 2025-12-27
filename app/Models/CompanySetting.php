<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'nama_perusahaan','nama_brand','slogan',
        'logo','favicon','warna_utama','warna_sekunder','footer_text',
        'email','no_wa','telepon','website',
        'alamat','kota','provinsi','kode_pos','negara',
        'nama_legal','bentuk_usaha','npwp','pajak_aktif',
        'prefix_invoice','prefix_pesanan',
        'nama_penanggung_jawab','jabatan_penanggung_jawab','ttd',
        'is_active',
    ];

    protected $casts = [
        'pajak_aktif' => 'boolean',
        'is_active' => 'boolean',
    ];

    /** Ambil setting aktif */
    public static function aktif(): ?self
    {
        return self::where('is_active', true)->first();
    }
}
