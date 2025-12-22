<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $fillable = ['mapel_id', 'kode_tp', 'deskripsi_tp'];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function nilaiTp()
    {
        return $this->hasMany(NilaiMapelTP::class, 'tp_id');
    }
}
