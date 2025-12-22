<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Fonnte;
use Illuminate\Support\Facades\Log;

class CatatanPrestasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'prestasi_id',
        'tanggal',
        'tingkat',
        'penghargaan',
        'poin',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /** 🔗 RELASI */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function prestasi()
    {
        return $this->belongsTo(Prestasi::class);
    }

    /** ⚡ OTOMATIS SAAT DIBUAT */
    protected static function booted()
    {
        static::creating(function ($record) {
            // Jika poin belum diisi, ambil dari master prestasi
            if (empty($record->poin)) {
                $record->poin = $record->prestasi?->poin ?? 0;
            }
        });

        static::created(function ($record) {
            try {
                $siswa = $record->siswa;
                if (!$siswa) return;

                // ✅ Tentukan nomor WA wali atau siswa
                $waliHp = $siswa->waliSantri->no_hp
                    ?? $siswa->wali->no_hp
                    ?? $siswa->no_hp
                    ?? null;

                // ✅ Kirim notifikasi WA hanya jika nomor ditemukan
                if ($waliHp) {
                    Fonnte::send($waliHp,
                        "🏆 *Prestasi Santri*\n\n" .
                        "Santri : *{$siswa->nama}*\n" .
                        "Prestasi : *{$record->prestasi->nama_prestasi}*\n" .
                        "Tingkat : *{$record->tingkat}*\n" .
                        ($record->penghargaan ? "Penghargaan : {$record->penghargaan}\n" : '') .
                        "Poin : +{$record->poin}\n\n" .
                        ($record->keterangan ? "_{$record->keterangan}_\n\n" : '') .
                        "Alhamdulillah, terus semangat meraih prestasi 🌟"
                    );
                }

                // ✅ Tambahkan poin ke siswa
                if (isset($siswa->poin_prestasi)) {
                    $siswa->increment('poin_prestasi', $record->poin);
                } elseif (isset($siswa->total_poin)) {
                    $siswa->increment('total_poin', $record->poin);
                }

            } catch (\Throwable $e) {
                Log::error('Gagal kirim WA Prestasi: ' . $e->getMessage());
            }
        });
    }
}
