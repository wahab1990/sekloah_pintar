<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplatePesan extends Model
{
    protected $table = 'template_pesan';
    protected $fillable = ['kode','judul','isi','aktif'];
    protected $casts = ['aktif' => 'boolean'];
}
