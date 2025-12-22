<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Siswa;
use App\Models\Tagihan;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'tagihan_id',
        'user_id',
        'tanggal_bayar',
        'metode',
        'jumlah',
        'bukti',
        'status',
        'fee',
        'total_bayar',
        'payment_url',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'jumlah' => 'float',
    ];

    // ========================================
    // 🔹 RELASI
    // ========================================
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswa()
    {
        return $this->hasOneThrough(
            Siswa::class,
            Tagihan::class,
            'id',          // Foreign key di Tagihan
            'id',          // Foreign key di Siswa
            'tagihan_id',  // Local key di Pembayaran
            'siswa_id'     // Local key di Tagihan
        );
    }

    // ========================================
    // 🔹 EVENT BOOT
    // ========================================
    protected static function booted()
    {
        static::created(fn($p) => static::updateTagihanDanStatus($p));
        static::updated(fn($p) => static::updateTagihanDanStatus($p));
        static::deleted(fn($p) => static::updateTagihanDanStatus($p));
        static::updated(function ($p) {
            if ($p->wasChanged('status') && $p->status === 'berhasil') {
                \App\Services\WhatsappService::sendPaymentMessage(
                    $p->tagihan->siswa,
                    $p->tagihan->jenisTagihan->nama_jenis ?? $p->tagihan->jenis,
                    $p->jumlah,
                    'berhasil'
                );
            }
        });
    }

    /**
     * 🔹 Update otomatis tagihan sesuai tipe (bebas / cicilan)
     */
    protected static function updateTagihanDanStatus(Pembayaran $pembayaran)
    {
        $tagihan = $pembayaran->tagihan ?? Tagihan::find($pembayaran->tagihan_id);
        if (!$tagihan) {
            Log::warning("⚠️ Pembayaran ID {$pembayaran->id} tidak memiliki tagihan terkait.");
            return;
        }

        // Hindari loop event: jangan update kalau tagihan baru saja disave di event ini
        if ($tagihan->wasRecentlyCreated) return;

        // Hitung total pembayaran BERHASIL saja
        $totalDibayar = $tagihan->pembayaran()
            ->where('status', 'berhasil')
            ->sum('jumlah');

        $tagihan->dibayar = $totalDibayar;
        $oldStatus = $tagihan->status;

        // =====================================
        // TIPE PEMBAYARAN: BEBAS / CICILAN
        // =====================================
        if ($tagihan->tipe === 'bebas') {
            if ($totalDibayar >= $tagihan->jumlah) {
                $tagihan->status = 'lunas';
            } elseif ($totalDibayar > 0) {
                $tagihan->status = 'menunggu';
            } else {
                $tagihan->status = 'belum_bayar';
            }
        } else {
            // Cicilan
            $jumlahCicilan = max($tagihan->total_cicilan ?? 1, 1);
            $nilaiCicilan  = $tagihan->jumlah / $jumlahCicilan;
            $cicilanTerbayar = floor($totalDibayar / $nilaiCicilan);
            $tagihan->dibayar = min($totalDibayar, $tagihan->jumlah);

            if ($cicilanTerbayar >= $jumlahCicilan) {
                $tagihan->status = 'lunas';
            } elseif ($cicilanTerbayar > 0) {
                $tagihan->status = 'menunggu';
            } else {
                $tagihan->status = 'belum_bayar';
            }
        }

        $tagihan->saveQuietly(); // 🔇 agar tidak memicu event lain

        // Kirim notifikasi hanya jika status berubah
        if ($oldStatus !== $tagihan->status) {
            static::kirimNotifikasiStatusTagihan($tagihan);
        }

        Log::info("✅ Tagihan {$tagihan->kode_tagihan} diperbarui: status {$oldStatus} → {$tagihan->status}");
    }

    /**
     * 🔹 Kirim notifikasi via Fonnte (status tagihan)
     */
    protected static function kirimNotifikasiStatusTagihan(Tagihan $tagihan)
    {
        try {
            $setting = Setting::first();
            if (!$setting || !$setting->fonnte_aktif || !$setting->fonnte_token) return;

            $siswa = $tagihan->siswa;
            if (!$siswa || empty($siswa->orangtua_phone)) return;

            $pesan = match ($tagihan->status) {
                'lunas' => "🎉 Halo {$siswa->nama}, tagihan *{$tagihan->jenis}* telah *LUNAS*. Terima kasih 🙏",
                'menunggu' => "📢 Halo {$siswa->nama}, pembayaran sebagian untuk tagihan *{$tagihan->jenis}* telah diterima. 
Sisa tagihan: Rp " . number_format(max(0, $tagihan->jumlah - $tagihan->dibayar), 0, ',', '.'),
                default => null,
            };

            if (!$pesan) return;

            Http::withHeaders([
                'Authorization' => $setting->fonnte_token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target' => $siswa->orangtua_phone,
                'message' => $pesan,
            ]);

            Log::info("📲 Notifikasi Fonnte terkirim ke {$siswa->orangtua_phone} ({$tagihan->status})");
        } catch (\Throwable $e) {
            Log::error('❌ Gagal kirim notifikasi Fonnte: ' . $e->getMessage());
        }
    }
}
