<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsensiGuru extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'lembaga_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'keterangan',
        'foto',
        'bukti',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
}
