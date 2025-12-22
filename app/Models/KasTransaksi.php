<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasTransaksi extends Model
{
    use HasFactory;

    protected $table = 'kas_transaksis';

    protected $fillable = [
        'yayasan_id',
        'lembaga_id',
        'tanggal',
        'tipe',
        'kategori',
        'sumber',
        'referensi_id',
        'deskripsi',
        'nominal',
        'metode',
        'status',
        'dibuat_oleh',
        'disetujui_oleh',
        'bukti',
    ];

    // Relasi
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // Accessor sederhana
    public function getIsMasukAttribute(): bool
    {
        return $this->tipe === 'masuk';
    }

    public function getIsKeluarAttribute(): bool
    {
        return $this->tipe === 'keluar';
    }
}
