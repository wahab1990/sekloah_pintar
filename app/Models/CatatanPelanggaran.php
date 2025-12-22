<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Fonnte;
use Carbon\Carbon;

class CatatanPelanggaran extends Model
{
    protected $fillable = ['siswa_id', 'pelanggaran_id', 'petugas_id', 'poin', 'tanggal', 'catatan'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
    public function pelanggaran()
    {
        return $this->belongsTo(Pelanggaran::class);
    }

    protected static function booted()
    {
        static::created(function ($record) {

            // ✅ Tambah total poin siswa
            $record->siswa->increment('total_poin', $record->poin);

            $siswa = $record->siswa;
            $waliHp = $siswa->wali->no_hp ?? $siswa->no_hp;
            $total = $siswa->total_poin;

            // ✅ Tentukan Level Tindakan
            if ($total < 20) {
                $level = 'Perlu Pembinaan ringan';
            } elseif ($total < 40) {
                $level = 'Sudah mengarah menuju perhatian serius';
            } elseif ($total < 60) {
                $level = 'Perlu Pemanggilan Wali';
            } else {
                $level = 'Skorsing / Pembinaan Khusus';
            }

            // ✅ Kirim WA ke wali
            if ($waliHp) {
                Fonnte::send(
                    $waliHp,
                    "⚠️ *Pelanggaran Disiplin*\n\n" .
                        "Santri : *{$siswa->nama}*\n" .
                        "Poin Baru : {$record->poin}\n" .
                        "Total Poin : *{$total}*\n" .
                        "Status : {$level}\n\n" .
                        "Mohon perhatian bersama 🙏"
                );
            }

            // ✅ Jika poin melewati 40 → Kirim WA ke ADMIN / Pembina
            if ($total >= 40) {
                $adminHp = setting('no_hp_admin') ?? null;
                if ($adminHp) {
                    Fonnte::send(
                        $adminHp,
                        "🚨 *Peringatan Disiplin Tingkat ORANYE / MERAH*\n\n" .
                            "Santri : *{$siswa->nama}*\n" .
                            "Total Poin : {$total}\n" .
                            "Tindakan : *{$level}*\n\n" .
                            "Segera lakukan pembinaan."
                    );
                }
            }
        });
    }
}
