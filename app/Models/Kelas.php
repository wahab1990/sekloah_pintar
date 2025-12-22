<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'nama_kelas',
        'guru_id',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    protected static function booted()
{
    static::addGlobalScope('lembaga', function ($query) {
        $user = auth()->user();

        // ✅ Cek apakah method isAdminLembaga() tersedia
        if ($user && method_exists($user, 'isAdminLembaga') && $user->isAdminLembaga() && $user->lembaga_id) {
            $query->where('lembaga_id', $user->lembaga_id);
        }
    });

    static::creating(function ($record) {
        $user = auth()->user();

        // ✅ Cek method isAdminLembaga() dulu
        if ($user && method_exists($user, 'isAdminLembaga') && $user->isAdminLembaga() && empty($record->lembaga_id)) {
            $record->lembaga_id = $user->lembaga_id;
        }
    });
}

}
