<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification as FilamentNotification;

class PembayaranCicilan extends Model
{
    protected $fillable = ['tagihan_id', 'jumlah', 'tanggal_bayar', 'keterangan'];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah' => 'float',
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    // relasi via tagihan (opsional)
    public function siswa()
    {
        return $this->hasOneThrough(
            Siswa::class,
            Tagihan::class,
            'id',        // FK di Tagihan
            'id',        // FK di Siswa
            'tagihan_id',
            'siswa_id'
        );
    }

    protected static function booted()
    {
        // helper kecil untuk sync status tagihan + kirim notif jika lunas
        $syncTagihan = function (self $cicilan) {
            $tagihan = $cicilan->tagihan;
            if (!$tagihan) {
                return;
            }

            // hitung ulang total cicilan
            $dibayar = $tagihan->pembayaranCicilans()->sum('jumlah');
            $tagihan->dibayar = $dibayar;

            // set status
            if ($dibayar >= $tagihan->jumlah) {
                $tagihan->status = 'lunas';
            } elseif ($dibayar > 0) {
                $tagihan->status = 'menunggu';
            } else {
                $tagihan->status = 'belum_bayar';
            }

            $tagihan->save();

            // jika barusan jadi lunas → kirim notifikasi
            if ($tagihan->status === 'lunas') {
                // 🔔 Notifikasi ke lonceng custom kamu
                // pastikan App\Models\Notification sudah ada (title, message, is_read)
                try {
                    \App\Models\Notification::create([
                        'title'   => 'Tagihan Lunas',
                        'message' => "Tagihan {$tagihan->kode_tagihan} ({$tagihan->jenis}) untuk siswa {$tagihan->siswa->nama} sudah LUNAS.",
                        'is_read' => false,
                    ]);
                } catch (\Throwable $e) {
                    // swallow saja supaya tidak ganggu flow
                }

                // 🟢 Toast Filament (admin yang sedang aktif)
                FilamentNotification::make()
                    ->title('Tagihan Lunas')
                    ->body("Tagihan {$tagihan->kode_tagihan} ({$tagihan->jenis}) milik {$tagihan->siswa->nama} telah lunas.")
                    ->success()
                    ->send();
            }
        };

        static::created($syncTagihan);
        static::updated($syncTagihan);
        static::deleted($syncTagihan);
    }
}
