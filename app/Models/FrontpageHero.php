<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrontpageHero extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'title',
        'subtitle',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Scope aktif */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /** Scope untuk urutan slider */
    public function scopeOrder($query)
    {
        return $query->orderBy('order');
    }
}
