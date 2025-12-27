<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $table = 'applications';

    protected $fillable = [
        'produk_id',
        'pelanggan_id',
        'nama_instansi',
        'jenis_instansi',
        'domain',
        'subdomain',
        'model_layanan',
        'status',
        'catatan_admin',
        'activated_at',
        'expired_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'expired_at'   => 'datetime',
    ];

    /* =====================
     * RELATIONS
     * ===================== */

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /* =====================
     * SCOPES
     * ===================== */

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /* =====================
     * HELPERS
     * ===================== */

    public function getUrlAplikasiAttribute(): ?string
    {
        if ($this->domain) {
            return 'https://' . $this->domain;
        }

        if ($this->subdomain) {
            return 'https://' . $this->subdomain;
        }

        return null;
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function isSaas(): bool
    {
        return $this->model_layanan === 'saas';
    }

    public function isSourceCode(): bool
    {
        return $this->model_layanan === 'source_code';
    }
}
