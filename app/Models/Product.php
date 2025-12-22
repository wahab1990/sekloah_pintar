<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    /**
     * Kolom yang bisa diisi (mass assignment).
     */
    protected $fillable = [
        'kode',
        'canteen_id',
        'name',
        'price',
        'stock',
        'category_id',  // relasi ke tabel categories
        'image',
    ];

    /**
     * Relasi ke Category.
     */
    // Model Product.php
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function canteen()
    {
        return $this->belongsTo(Canteen::class, 'canteen_id');
    }
    /**
     * Accessor untuk harga dengan format Rupiah.
     */
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Accessor untuk path gambar.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-product.png');
    }
}
