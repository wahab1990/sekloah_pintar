<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPesan extends Model
{
    protected $table = 'log_pesan';
    protected $fillable = [
        'pelanggan_id','channel','tujuan','kode_template','status','payload','response'
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }
}
