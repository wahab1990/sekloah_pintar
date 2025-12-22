<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'kode',
        'name',
    ];

    /**
     * Relasi ke Produk
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    /**
     * Generate kode otomatis saat membuat kategori baru
     */
    protected static function booted()
    {
        static::creating(function ($category) {
            if (empty($category->kode)) {
                $lastKode = static::orderBy('id', 'desc')->value('kode');

                if ($lastKode) {
                    // Ambil angka dari format KTG-XXX
                    $num = (int) str_replace('KTG-', '', $lastKode);
                    $newNum = str_pad($num + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    $newNum = '001';
                }

                $category->kode = 'KTG-' . $newNum;
            }
        });
    }
}
