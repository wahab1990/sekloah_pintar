<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahfidzSetoran extends Model
{
    protected $fillable = [
        'siswa_id',
        'guru_id',
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'tanggal',
        'jam',
        'surat',
        'ayat_mulai',
        'ayat_selesai',
        'jenis',
        'nilai',
        'predikat',
        'jumlah_ayat',
        'catatan',
        'audio_path',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam'     => 'datetime:H:i',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    // Helper untuk format range ayat
    public function getRangeAyatAttribute(): ?string
    {
        if (! $this->ayat_mulai && ! $this->ayat_selesai) {
            return null;
        }

        if ($this->ayat_mulai === $this->ayat_selesai) {
            return "Ayat {$this->ayat_mulai}";
        }

        return "Ayat {$this->ayat_mulai}–{$this->ayat_selesai}";
    }
}
