<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'lembaga_id',
        'profile_photo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Relasi ke lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Role Authorization untuk Filament
     * Hanya user admin (yayasan & admin lembaga) yang boleh login ke panel Filament
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, [
            'yayasan',
            'admin_lembaga',
            'kepala_sekolah',
            'operator_sekolah',
            'waka_kurikulum',
            'waka_kesiswaan',
            'bendahara',
        ]);
    }

    /**
     * Role Helpers
     * (dipakai untuk check akses di resource/policy)
     */
    public function isYayasan()
    {
        return $this->role === 'yayasan';
    }
    public function isAdminLembaga()
    {
        return $this->role === 'admin_lembaga';
    }
    public function isKepalaSekolah()
    {
        return $this->role === 'kepala_sekolah';
    }
    public function isOperatorSekolah()
    {
        return $this->role === 'operator_sekolah';
    }
    public function isWakaKurikulum()
    {
        return $this->role === 'waka_kurikulum';
    }
    public function isWakaKesiswaan()
    {
        return $this->role === 'waka_kesiswaan';
    }
    public function isBendahara()
    {
        return $this->role === 'bendahara';
    }
}
