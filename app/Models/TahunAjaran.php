<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'semester', 'aktif'];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function getLabelAttribute(): string
    {
        return $this->nama . ' (' . $this->semester . ')';
    }
    public function nilaiMapels()
    {
        return $this->hasMany(NilaiMapel::class);
    }
    public function nilaiKepribadians()
    {
        return $this->hasMany(\App\Models\NilaiKepribadian::class, 'tahun_ajaran_id');
    }
}
