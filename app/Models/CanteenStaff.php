<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ bukan Model biasa
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CanteenStaff extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'canteen_staff';
    protected $guard = 'kantin';

    protected $fillable = [
        'canteen_id',
        'nama_staf',
        'email',
        'password',
        'telepon',
        'jabatan',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function isManager(): bool
    {
        return $this->jabatan === 'manager';
    }

    // cek apakah user kasir
    public function isKasir(): bool
    {
        return $this->jabatan === 'kasir';
    }
    // kalau ada relasi ke tabel kantin
    public function canteen()
    {
        return $this->belongsTo(Canteen::class);
    }
    public function lembaga()
    {
        return $this->belongsTo(\App\Models\Lembaga::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'processed_by');
    }
}
