<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiSmp extends Model
{
    use HasFactory;

    protected $table = 'nilai_smp'; // karena singular

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'pengetahuan',
        'keterampilan',
        'predikat_pengetahuan',
        'predikat_keterampilan',
        'deskripsi_pengetahuan',
        'deskripsi_keterampilan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
    public function tahunAjaran()
{
    return $this->belongsTo(TahunAjaran::class);
}

}
