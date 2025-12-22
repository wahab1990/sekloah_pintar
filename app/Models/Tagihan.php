<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihans';

    protected $fillable = [
        'siswa_id',
        'siswa_ppdb_id',
        'tahun_ajaran_id',
        'jenis_tagihan_id',
        'kode_tagihan',
        'jenis',
        'tipe',
        'total_cicilan',
        'tanggal_tagih',
        'jumlah',
        'dibayar',
        'status',
        'periode',
        'lembaga_id',
    ];

    protected $casts = [
        'jumlah' => 'float',
        'dibayar' => 'float',
        'tanggal_tagih' => 'datetime',
    ];
    protected $dates = ['tanggal_tagih'];
    // ===============================
    // 🔗 RELASI
    // ===============================
    public function lembaga()
    {
        return $this->belongsTo(\App\Models\Lembaga::class, 'lembaga_id');
    }
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }


public function siswaPpdb()
{
    return $this->belongsTo(\App\Models\SiswaPpdb::class, 'siswa_ppdb_id');
}

    public function jenisTagihan()
    {
        return $this->belongsTo(JenisTagihan::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function cicilans()
    {
        return $this->hasMany(PembayaranCicilan::class);
    }

    // ===============================
    // 💰 AKSESOR (PROGRESS CICILAN)
    // ===============================
    public function getProgressAttribute(): float
    {
        $total = $this->jumlah ?: 0;
        $dibayar = $this->dibayar ?: 0;

        if ($total <= 0) {
            return 0;
        }

        return round(($dibayar / $total) * 100, 2);
    }

    // ===============================
    // ⚙️ SCOPES TAMBAHAN (opsional)
    // ===============================
    public function scopeBelumBayar($query)
    {
        return $query->where('status', 'belum_bayar');
    }

    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    public function scopePeriode($query, $periode)
    {
        return $query->where('periode', $periode);
    }
}
