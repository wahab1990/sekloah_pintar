<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tiket extends Model
{
    protected $table = 'tiket';

    protected $fillable = [
        'kode','pelanggan_id','pesanan_id','subjek','deskripsi',
        'prioritas','status','assigned_to'
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function balasan(): HasMany
    {
        return $this->hasMany(TiketBalasan::class, 'tiket_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'assigned_to');
    }
    public function getIsUnreadForAdminAttribute(): bool
{
    $last = $this->balasan()->latest()->first();

    return $last && $last->pengirim === 'pelanggan';
}
}
