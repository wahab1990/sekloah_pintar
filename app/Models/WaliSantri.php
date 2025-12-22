<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Laravel\Sanctum\HasApiTokens;

class WaliSantri extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $table = 'wali_santris';
    protected $fillable = [
        'nama',
        'email',
        'daily_limit',
        'no_hp',
        'password',
        'alamat',
        'pekerjaan',
        'foto',
    ];

    protected $hidden = [
        'password',
    ];

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'wali_id');
    }
    public function depositedBy()
{
    return $this->belongsTo(WaliSantri::class, 'deposited_by');
}

}
