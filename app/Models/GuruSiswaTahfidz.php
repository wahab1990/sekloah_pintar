<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GuruSiswaTahfidz extends Model
{
    use HasFactory;

    protected $table = 'guru_siswa_tahfidz';

    protected $fillable = [
        'guru_id',
        'siswa_id',
        'keterangan',
    ];

    public function guru()
    {
        return $this->belongsTo(\App\Models\Guru::class);
    }

    public function siswa()
    {
        return $this->belongsTo(\App\Models\Siswa::class);
    }
}
