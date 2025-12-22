<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'siswa_id',        
        'processed_by',
        'canteen_id',
        'total',
    ];

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class, 'canteen_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(CanteenStaff::class, 'processed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
