<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiMapel extends Model
{
    use HasFactory;

    protected $table = 'nilai_mapel';

    protected $fillable = [
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'siswa_id',
        'mapel_id',
        'nilai',
        'predikat',
        'deskripsi',
    ];

    // 🔗 Relasi
    public function lembaga()   { return $this->belongsTo(Lembaga::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function siswa()     { return $this->belongsTo(Siswa::class); }
    public function mapel()     { return $this->belongsTo(Mapel::class); }

    // 💡 Predikat otomatis
    public static function getPredikat($nilai): ?string
    {
        if ($nilai === null) return null;
        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default => 'D',
        };
    }
}
