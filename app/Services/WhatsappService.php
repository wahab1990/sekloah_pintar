<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\WhatsappSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    /**
     * Kirim pesan WA menggunakan Fonnte
     */
    public static function sendMessage(string $to, string $message): bool
    {
        $setting = WhatsappSetting::where('aktif', 1)->first();

        if (!$setting || !$setting->api_token) {
            Log::warning("⚠️ WA Gateway tidak aktif atau token kosong.");
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $setting->api_token,
            ])->asForm()->post('https://api.fonnte.com/send', [
                'target'  => $to,
                'message' => $message,
            ]);

            if (!$response->successful()) {
                Log::warning("⚠️ WA gagal terkirim", $response->json());
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error("❌ WA Exception: " . $e->getMessage());
            return false;
        }
    }


    /**
     * 🔔 Notifikasi TOP UP saldo
     */
    public static function sendDepositMessage(Siswa $siswa, float $nominal): bool
    {
        $setting  = WhatsappSetting::where('aktif', 1)->first();
        $template = $setting?->pesan_deposit
            ?? "✅ *Top-Up Berhasil*\n\nNama: {{nama}}\nJumlah: Rp {{nominal}}\nSaldo Akhir: Rp {{saldo}}";

        $message = str_replace(
            ['{{nama}}', '{{nominal}}', '{{saldo}}'],
            [
                $siswa->nama,
                number_format($nominal, 0, ',', '.'),
                number_format($siswa->saldo_tabungan, 0, ',', '.')
            ],
            $template
        );

        $noHp = $siswa->wali?->no_hp;

        if (!$noHp) {
            Log::warning("⚠️ Tidak dapat kirim WA: No HP wali kosong. Siswa #{$siswa->id}");
            return false;
        }

        return self::sendMessage($noHp, $message);
    }


    /**
     * 🛒 Notifikasi Transaksi Kantin
     */
    public static function sendTransactionMessage(Siswa $siswa, string $produk, float $nominal): bool
    {
        $setting  = WhatsappSetting::where('aktif', 1)->first();
        $template = $setting?->pesan_transaksi
            ?? "🛒 *Transaksi Kantin*\nProduk: {{produk}}\nHarga: Rp {{nominal}}\nSaldo Sisa: Rp {{saldo}}";

        $message = str_replace(
            ['{{produk}}', '{{nominal}}', '{{saldo}}'],
            [
                $produk,
                number_format($nominal, 0, ',', '.'),
                number_format($siswa->saldo_tabungan, 0, ',', '.')
            ],
            $template
        );

        $noHp = $siswa->wali?->no_hp;

        if (!$noHp) {
            Log::warning("⚠️ Tidak dapat kirim WA TRANSAKSI: No HP wali kosong. Siswa #{$siswa->id}");
            return false;
        }

        return self::sendMessage($noHp, $message);
    }


    /**
     * 💸 Notifikasi Penarikan Saldo
     */
    public static function sendWithdrawMessage(Siswa $siswa, float $nominal): bool
    {
        $setting  = WhatsappSetting::where('aktif', 1)->first();
        $template = $setting?->pesan_withdraw
            ?? "💸 *Penarikan Saldo*\nJumlah: Rp {{nominal}}\nSaldo Sisa: Rp {{saldo}}";

        $message = str_replace(
            ['{{nominal}}', '{{saldo}}'],
            [
                number_format($nominal, 0, ',', '.'),
                number_format($siswa->saldo_tabungan, 0, ',', '.')
            ],
            $template
        );

        $noHp = $siswa->wali?->no_hp;

        if (!$noHp) {
            Log::warning("⚠️ Tidak dapat kirim WA WITHDRAW: No HP wali kosong. Siswa #{$siswa->id}");
            return false;
        }

        return self::sendMessage($noHp, $message);
    }

    /**
     * 💳 Notifikasi Pembayaran Tagihan (Saldo / Manual / Tripay)
     */
    public static function sendPaymentMessage(Siswa $siswa, string $tagihan, float $nominal, string $status, ?string $paymentUrl = null): bool
    {
        $setting = WhatsappSetting::where('aktif', 1)->first();

        if (!$setting) return false;

        // Tentukan template sesuai status
        if ($status === 'pending') {
            $template = $setting->pesan_pembayaran_pending
                ?? "🧾 *Menunggu Pembayaran Tagihan*\n\nSiswa: {{nama}}\nTagihan: {{tagihan}}\nTotal: Rp {{nominal}}\n\nSilakan selesaikan pembayaran.";
        } else {
            $template = $setting->pesan_pembayaran_berhasil
                ?? "✅ *Pembayaran Berhasil*\n\nSiswa: {{nama}}\nTagihan: {{tagihan}}\nJumlah: Rp {{nominal}}\nSaldo Sisa: Rp {{saldo}}";
        }

        $message = str_replace(
            ['{{nama}}', '{{tagihan}}', '{{nominal}}', '{{saldo}}'],
            [
                $siswa->nama,
                $tagihan,
                number_format($nominal, 0, ',', '.'),
                number_format($siswa->saldo_tabungan, 0, ',', '.'),
            ],
            $template
        );

        // Tambahkan link pembayaran jika ada (Tripay)
        if ($paymentUrl) {
            $message .= "\n\n🔗 *Bayar Disini:*\n{$paymentUrl}";
        }

        $noHp = $siswa->wali?->no_hp;

        if (!$noHp) {
            Log::warning("⚠️ Tidak dapat kirim WA: No HP wali kosong. Siswa #{$siswa->id}");
            return false;
        }

        return self::sendMessage($noHp, $message);
    }
    public static function sendAbsenMessage(Siswa $siswa, string $jenis, string $jam): bool
    {
        $setting = WhatsappSetting::where('aktif', 1)->first();
        if (!$setting || !$setting->api_token) return false;

        $template = $jenis === 'masuk'
            ? ($setting->pesan_absen_masuk ?? "✅ *Absensi Masuk*\nNama: {{nama}}\nKelas: {{kelas}}\nJam Masuk: {{jam}}")
            : ($setting->pesan_absen_pulang ?? "👋 *Pulang Sekolah*\nNama: {{nama}}\nKelas: {{kelas}}\nJam Pulang: {{jam}}");

        $message = str_replace(
            ['{{nama}}', '{{kelas}}', '{{jam}}'],
            [$siswa->nama, $siswa->kelas->nama_kelas ?? '-', $jam],
            $template
        );

        $noHp = $siswa->wali?->no_hp;
        if (!$noHp) return false;

        return self::sendMessage($noHp, $message);
    }
}
