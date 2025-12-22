<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'seo_description',
        'image',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Scope: Hanya tampilkan yang sudah publish
    public function scopePublished($query)
    {
        return $query->where('is_published', 1)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    // Auto set slug kalau tidak diisi
    protected static function booted()
    {
        static::saving(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    // URL otomatis
    public function getUrlAttribute()
    {
        return url('/berita/' . $this->slug);
    }
}
