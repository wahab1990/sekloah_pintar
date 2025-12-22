<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Yayasan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'email',
        'logo',
        'deskripsi',
        'kepala_yayasan',
        'warna_tema',
        'bank',
        'no_rekening',
        'atas_nama',
        'maps',
        // TRIPAY
        'tripay_api_key',
        'tripay_private_key',
        'tripay_merchant_code',
        'tripay_sandbox',

        // FONNTE
        'fonnte_token',

        // Catatan
        'catatan_rekening',

        // 🔥 Akun Jurnal
        'akun_kas_id',
        'akun_bank_id',
        'akun_pendapatan_spp_id',
        'akun_pendapatan_kantin_id',
        'akun_pendapatan_lain_id',
        'akun_beban_gaji_id',
        'akun_utang_kasbon_id',
        'akun_tabungan_siswa_id',
    ];

    /** =========================================================================
     *  RELASI
     *  ========================================================================= */

    /** Lembaga dalam yayasan */
    public function lembagas()
    {
        return $this->hasMany(Lembaga::class);
    }

    /** =========================================================================
     *  RELASI AKUN JURNAL (untuk otomatisasi)
     *  ========================================================================= */

    public function akunKas()
    {
        return $this->belongsTo(Account::class, 'akun_kas_id');
    }

    public function akunBank()
    {
        return $this->belongsTo(Account::class, 'akun_bank_id');
    }

    public function akunPendapatanSPP()
    {
        return $this->belongsTo(Account::class, 'akun_pendapatan_spp_id');
    }

    public function akunPendapatanKantin()
    {
        return $this->belongsTo(Account::class, 'akun_pendapatan_kantin_id');
    }

    public function akunPendapatanLain()
    {
        return $this->belongsTo(Account::class, 'akun_pendapatan_lain_id');
    }

    public function akunBebanGaji()
    {
        return $this->belongsTo(Account::class, 'akun_beban_gaji_id');
    }

    public function akunUtangKasbon()
    {
        return $this->belongsTo(Account::class, 'akun_utang_kasbon_id');
    }

    public function akunTabunganSiswa()
    {
        return $this->belongsTo(Account::class, 'akun_tabungan_siswa_id');
    }

    /** =========================================================================
     *  LOGO URL
     *  ========================================================================= */
    public function getLogoUrlAttribute(): string
    {
        if ($this->logo && file_exists(storage_path('app/public/' . $this->logo))) {
            return asset('storage/' . $this->logo);
        }

        return asset('images/logo.png');
    }
}
