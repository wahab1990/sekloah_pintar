<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FrontpageFitur extends Model
{
    use HasFactory;

    protected $table = 'frontpage_fiturs';

    protected $fillable = [
        'judul',
        'ikon',
        'urutan',
        'aktif',
    ];
}
