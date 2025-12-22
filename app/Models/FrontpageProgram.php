<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrontpageProgram extends Model
{
    protected $fillable = [
        'icon',
        'title',
        'description',
        'order',
        'is_active',
    ];
}
