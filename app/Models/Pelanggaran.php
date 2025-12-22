<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = ['nama_pelanggaran', 'kategori', 'poin', 'deskripsi'];

    public function catatan()
    {
        return $this->hasMany(CatatanPelanggaran::class);
    }
}
