<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiKepribadian extends Model
{
    use HasFactory;

    protected $table = 'nilai_kepribadians'; // ✅ pastikan eksplisit agar aman di query

    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'aspek',
        'predikat',
        'deskripsi',
    ];

    /* ======================================================
       🔗 RELATIONSHIP
       ====================================================== */

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'lembaga_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /* ======================================================
       🧠 ACCESSORS & HELPERS
       ====================================================== */

    // 🔤 Otomatis huruf besar untuk predikat
    public function setPredikatAttribute($value)
    {
        $this->attributes['predikat'] = strtoupper(trim($value ?? ''));
    }

    // 🔤 Getter agar predikat tampil huruf besar di view juga
    public function getPredikatAttribute($value)
    {
        return strtoupper($value ?? '');
    }

    // 🧮 Predikat otomatis jika nilai angka diberikan
    public static function predikatOtomatis(?int $nilai): string
    {
        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default => 'D',
        };
    }

    // 📝 Deskripsi otomatis sesuai predikat
    public static function deskripsiOtomatis(?string $predikat): string
    {
        return match (strtoupper($predikat)) {
            'A' => 'Memiliki akhlak dan kepribadian yang sangat baik serta menjadi teladan.',
            'B' => 'Memiliki akhlak dan kepribadian yang baik serta berperilaku sopan terhadap guru dan teman.',
            'C' => 'Cukup baik dalam sikap dan tanggung jawab, namun masih perlu peningkatan.',
            'D' => 'Perlu bimbingan dalam meningkatkan kedisiplinan dan sikap terhadap lingkungan.',
            default => '',
        };
    }
}
