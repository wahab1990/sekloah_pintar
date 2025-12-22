<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GajiPegawaiDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'gaji_pegawai_id',
        'tipe',
        'nama_komponen',
        'qty',
        'nominal',
        'is_plus',
    ];

    /* =============================
     | RELATION
     ============================= */
    public function gaji()
    {
        return $this->belongsTo(GajiPegawai::class, 'gaji_pegawai_id');
    }

    /* =============================
     | LOGIKA KASBON
     ============================= */
    public function setTipeAttribute($value)
    {
        $this->attributes['tipe'] = $value;

        // Kasbon = potongan (wajib minus)
        if ($value === 'kasbon') {
            $this->attributes['is_plus'] = false;
        }
    }

    /* =============================
     | VALIDASI AGAR NOMINAL INTEGERS
     ============================= */
    public function setNominalAttribute($value)
    {
        // Hilangkan titik, koma, simbol, dll → hanya angka
        $this->attributes['nominal'] = (int) preg_replace('/\D/', '', $value);
    }

    public function setQtyAttribute($value)
    {
        $this->attributes['qty'] = (int) $value;
    }

    /* =============================
     | SUBTOTAL OTOMATIS
     ============================= */
    public function getSubtotalAttribute(): float
    {
        return (float) ($this->qty * $this->nominal);
    }
}
