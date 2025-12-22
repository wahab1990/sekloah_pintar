<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WaliPpdb extends Authenticatable
{
    use HasFactory;

    protected $table = 'wali_ppdb';

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'password',
        'otp_code',
        'otp_expires_at',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'otp_code',
        'remember_token',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
    ];

    public function siswas()
    {
        return $this->hasMany(SiswaPpdb::class, 'wali_id');
    }
}
