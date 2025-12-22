<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiCp extends Model
{
    use HasFactory;

    protected $table = 'nilai_cp';

    protected $fillable = [
        'tahun_ajaran_id',
        'semester',
        'siswa_id',
        'mapel_id',
        'capaian_id',
        'nilai',
        'predikat',
        'deskripsi',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function capaian()
    {
        return $this->belongsTo(CapaianKompetensi::class, 'capaian_id');
    }
}
