<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasbonPegawai extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'kode',
        'tanggal_pengajuan',
        'jumlah',
        'sisa',
        'status',
        'cara_potong',
        'cicilan_per_periode',
        'periode_mulai',
        'keterangan',
        'disetujui_pada',
        'disetujui_oleh',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'disetujui_pada'    => 'datetime',
        'jumlah'            => 'integer',
        'sisa'              => 'integer',
        'cicilan_per_periode' => 'integer',
    ];

    /* =======================================================
     | RELATION
     ======================================================= */

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    /* =======================================================
     | SCOPE: KASBON YANG SIAP DIPOTONG
     | - status: disetujui
     | - sisa > 0
     | - cek periode mulai
     ======================================================= */

    public function scopeAktif($query)
    {
        return $query->where('status', 'disetujui')->where('sisa', '>', 0);
    }

    public function scopeSiapDipotong($query, $periodeGaji)
    {
        return $query->aktif()
            ->where(function ($q) use ($periodeGaji) {
                $q->whereNull('periode_mulai')
                  ->orWhere('periode_mulai', '<=', $periodeGaji);
            });
    }

    /* =======================================================
     | HITUNG SISA KASBON / PEMOTONGAN
     ======================================================= */

    public function potong(int $jumlah)
    {
        $jumlah = max(0, (int)$jumlah);

        $sisaBaru = $this->sisa - $jumlah;

        if ($sisaBaru <= 0) {
            $this->sisa   = 0;
            $this->status = 'selesai';
        } else {
            $this->sisa = $sisaBaru;
        }

        $this->save();
    }

    /* =======================================================
     | SUBTOTAL KASBON (TOTAL MINUS)
     ======================================================= */

    public function getSubtotalAttribute(): int
    {
        return (int)$this->jumlah - (int)$this->sisa;
    }

    /* =======================================================
     | LABEL STATUS — (opsional untuk output UI)
     ======================================================= */

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending'   => 'Menunggu Persetujuan',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            'selesai'   => 'Lunas / Selesai',
            default     => ucfirst($this->status),
        };
    }
}
