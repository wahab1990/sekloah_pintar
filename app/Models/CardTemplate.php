<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardTemplate extends Model
{
    protected $fillable = [
        'name', 'type', 'front_image', 'back_image', 'custom_html', 'default_settings'
    ];

    protected $casts = [
        'default_settings' => 'array'
    ];

    public function settings()
    {
        return $this->hasMany(CardSetting::class, 'template_id');
    }
}
