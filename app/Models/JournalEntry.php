<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    protected $fillable = [
        'yayasan_id',
        'lembaga_id',
        'tanggal',
        'kode',
        'jenis',
        'referensi_id',
        'keterangan'
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class);
    }

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }

    public function referensi()
    {
        return $this->morphTo(null, 'referensi_tipe', 'referensi_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($entry) {

            // Yayasan hanya satu → set otomatis
            $entry->yayasan_id = 1;

            // Generate kode jika belum ada
            if (empty($entry->kode)) {
                $entry->kode = self::generateKode();
            }
        });
    }

    public static function generateKode()
    {
        $prefix = 'JU-' . now()->format('Ymd') . '-';

        $last = self::where('kode', 'LIKE', "{$prefix}%")
            ->orderBy('kode', 'desc')
            ->first();

        $next = $last
            ? intval(substr($last->kode, -4)) + 1
            : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

}
