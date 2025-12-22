<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapaianKompetensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'mapel_id',
        'kelas_id',
        'kode_cp',
        'uraian',
        'fase',
        'aktif',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function nilaiCapaian()
    {
        return $this->hasMany(NilaiCp::class, 'capaian_id');
    }
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
