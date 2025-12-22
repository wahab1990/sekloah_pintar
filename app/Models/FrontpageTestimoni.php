<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrontpageTestimoni extends Model
{
    protected $fillable = [
        'nama',
        'role',
        'isi',
        'photo',
        'order',
        'is_active',
    ];
}
