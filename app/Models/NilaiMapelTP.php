<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiMapelTP extends Model
{
    protected $table = 'nilai_mapel_tp';

    protected $fillable = [
        'nilai_mapel_id',
        'tp_id',
        'nilai',
        'predikat',
        'deskripsi',
    ];

    public function tp()
    {
        return $this->belongsTo(TujuanPembelajaran::class, 'tp_id');
    }

    public function nilaiMapel()
    {
        return $this->belongsTo(NilaiMapel::class);
    }
}
