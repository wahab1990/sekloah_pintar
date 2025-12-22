<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    use HasFactory;

    protected $table = 'transaction_items';

    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price'    => 'integer',
        'subtotal' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $item) {
            $qty   = (int) ($item->quantity ?? 0);
            $price = (int) ($item->price ?? 0);
            $item->subtotal = $qty * $price; // ← selalu set sebelum save
        });
    }
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
