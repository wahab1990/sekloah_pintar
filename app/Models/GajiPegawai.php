<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GajiPegawai extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'bulan',
        'tahun',
        'periode',
        'gaji_pokok',
        'total_tunjangan',
        'total_potongan',
        'total_kasbon',
        'total_gaji_bersih',
        'status_pembayaran',
        'tanggal_gajian',
        'metode_bayar',
        'payment_reference',
    ];

    protected $casts = [
        'tanggal_gajian' => 'date',
        'gaji_pokok'     => 'integer',
        'total_tunjangan' => 'integer',
        'total_potongan' => 'integer',
        'total_kasbon'   => 'integer',
        'total_gaji_bersih' => 'integer',
    ];


    /* =====================================================
     | RELATION
     ===================================================== */
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function details()
    {
        return $this->hasMany(GajiPegawaiDetail::class);
    }


    /* =====================================================
     | ACCESSOR
     ===================================================== */
    public function getTotalPendapatanAttribute()
    {
        // pendapatan = gaji pokok + total tunjangan
        return (int)$this->total_tunjangan;
    }
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /* =====================================================
     | HITUNG TOTAL GAJI
     ===================================================== */
    public function hitungTotal(): array
    {
        $details = $this->details()->get();

        $totalPlus   = 0;
        $totalMinus  = 0;

        foreach ($details as $d) {

            $qty     = (int) ($d->qty ?? 1);
            $nominal = (int) ($d->nominal ?? 0);
            $nilai   = $qty * $nominal;

            if ($d->is_plus) {
                $totalPlus += $nilai;
            } else {
                $totalMinus += $nilai;
            }
        }

        $tunjangan  = $totalPlus;
        $pendapatan = (int)$this->gaji_pokok + $tunjangan;

        $totalPotongan = $totalMinus + (int)$this->total_kasbon;

        $gajiBersih = $pendapatan - $totalPotongan;

        return [
            'plus'         => $totalPlus,
            'minus'        => $totalMinus,
            'tunjangan'    => $tunjangan,
            'potongan'     => $totalMinus,
            'gaji_bersih'  => $gajiBersih,
        ];
    }


    /* =====================================================
     | AUTO UPDATE GAJI — AUTO POTONG KASBON
     ===================================================== */
    protected static function booted()
    {
        static::saving(function (self $gaji) {

            // BUAT PERIODE (YYYY-MM)
            $tahun = (int) ($gaji->tahun ?? now()->year);
            $bulan = (int) ($gaji->bulan ?? now()->month);
            $gaji->periode = sprintf('%04d-%02d', $tahun, $bulan);

            /* ===========================================
             | AMBIL KASBON YANG MASIH SISA
             =========================================== */
            $kasbonList = \App\Models\KasbonPegawai::aktif()
                ->where('guru_id', $gaji->guru_id)
                ->get();

            $totalKasbonPotong = 0;

            foreach ($kasbonList as $kasbon) {

                $jumlahPotong = $kasbon->cara_potong === 'penuh'
                    ? $kasbon->sisa
                    : min((int)$kasbon->cicilan_per_periode, (int)$kasbon->sisa);

                $totalKasbonPotong += $jumlahPotong;

                // potong kasbon
                $kasbon->potong($jumlahPotong);
            }

            $gaji->total_kasbon = $totalKasbonPotong;

            /* ===========================================
             | HITUNG TOTAL GAJI
             =========================================== */
            $hasil = $gaji->hitungTotal();

            $gaji->total_tunjangan   = $hasil['tunjangan'];
            $gaji->total_potongan    = $hasil['potongan'];
            $gaji->total_gaji_bersih = $hasil['gaji_bersih'];
        });
    }
}
