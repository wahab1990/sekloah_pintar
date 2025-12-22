<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    // Tambahkan fillable agar mass assignment bisa
    protected $fillable = [
        'judul',
        'isi',
        'tanggal_mulai',
        'tanggal_selesai',
        'kategori',
        'is_active',
    ];

    // Kalau mau pakai guarded kosong, juga bisa:
    // protected $guarded = [];
}
