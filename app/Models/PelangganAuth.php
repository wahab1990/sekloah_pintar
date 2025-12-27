<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelangganAuth extends Model
{
    protected $table = 'pelanggan_auth';
    protected $guarded = [];
    protected $fillable = ['pelanggan_id', 'email', 'password'];

    protected $hidden = ['password'];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
