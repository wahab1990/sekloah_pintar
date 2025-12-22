<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrontpageGallery extends Model
{
    protected $fillable = [
        'image',
        'title',
        'caption',
        'order',
        'is_active',
    ];
}
