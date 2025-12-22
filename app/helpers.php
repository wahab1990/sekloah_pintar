<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Ambil nilai setting dari tabel settings.
 */
if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        static $settings = null;
        if ($settings === null) $settings = Setting::first();
        return $settings?->{$key} ?? $default;
    }
}

/**
 * Format angka ke Rupiah
 */
if (!function_exists('format_rupiah')) {
    function format_rupiah($angka)
    {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}

/**
 * Normalisasi Nomor HP ke format internasional (62)
 */
if (!function_exists('normalize_phone')) {
    function normalize_phone($no)
    {
        $no = preg_replace('/\D/', '', $no); // hapus simbol
        if (substr($no, 0, 1) == '0') {
            $no = '62' . substr($no, 1);
        }
        return $no;
    }
}

/**
 * Kirim WhatsApp via Fonnte (fungsi umum)
 */
if (!function_exists('send_wa')) {
    function send_wa($target, $message)
    {
        $token = setting('fonnte_token');
        if (!$token || !$target || !$message) return false;

        $target = normalize_phone($target);

        return Http::withHeaders([
            'Authorization' => $token
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ])->body();
    }
}

/**
 * WhatsApp otomatis ketika pendaftar baru
 */
if (!function_exists('send_wa_ppdb')) {
    function send_wa_ppdb($ppdb)
    {
        $token = setting('fonnte_token');
        if (!$token || !$ppdb->no_hp) {
            return;
        }

        // ✅ Normalisasi nomor HP ke format internasional
        $nohp = normalize_phone($ppdb->no_hp);

        // ✅ Nama lembaga aman meskipun relasi null
        $namaLembaga = $ppdb->lembaga->nama ?? 'Lembaga Tujuan';

        // ✅ Link tracking status
        $link = url('/ppdb/track/' . $ppdb->kode_pendaftaran);

        // ✅ Pesan WhatsApp
        $message =
            "🕌 *Pendaftaran Santri Baru {$namaLembaga}*\n\n" .
            "Assalamu'alaikum Wr Wb 🙏\n\n" .
            "Terima kasih telah melakukan pendaftaran.\n\n" .
            "👤 *Nama:* {$ppdb->nama_lengkap}\n" .
            "🧾 *Nomor Pendaftaran:* {$ppdb->kode_pendaftaran}\n\n" .
            "📍 Cek status pendaftaran Anda di:\n{$link}\n\n" .
            "Panitia akan menghubungi melalui WhatsApp untuk tahap berikutnya.\n\n" .
            "*Wassalamu'alaikum Wr Wb* 🌿";

        // ✅ Kirim WA pakai helper utama
        send_wa($nohp, $message);
    }
}

/**
 * WhatsApp otomatis ketika status PPDB diubah
 */
if (!function_exists('send_wa_ppdb_update')) {
    function send_wa_ppdb_update($ppdb)
    {
        $token = setting('fonnte_token');
        if (!$token || !$ppdb->no_hp) return;

        $nohp = normalize_phone($ppdb->no_hp);
        $link = route('ppdb.track', ['nomor' => $ppdb->kode_pendaftaran]);

        // 🕌 Identitas
        $nama = $ppdb->nama_lengkap;
        $no = $ppdb->kode_pendaftaran;

        // ✉️ Pilih pesan berdasarkan status
        switch ($ppdb->status) {

            case 'diterima':
                $message = "
🕌 *PPDB DITERIMA*

Alhamdulillah, pendaftaran *{$nama}* telah *DITERIMA* ✅

Nomor Pendaftaran: *{$no}*

Silakan menunggu informasi *daftar ulang* berikutnya.
Pantau status di:
{$link}

Terima kasih 🙏🌿
            ";
                break;

            case 'ditolak':
                $catatan = $ppdb->catatan_seleksi ?: 'Belum ada keterangan tambahan.'; // ✅ fallback jika kosong

                $message = "
🕌 *Informasi Hasil Seleksi PPDB*

Mohon maaf, setelah melalui proses seleksi dan musyawarah,
ananda *{$nama}* *belum dapat diterima* untuk tahun ajaran ini 🙏

📌 *Catatan Seleksi:*
{$catatan}

Tetap semangat belajar dan jangan berkecil hati ya 🌿
InsyaAllah Allah selalu menyiapkan jalan yang terbaik.
    ";
                break;



            default:
                $message = "
🕌 *Update Status PPDB*

Pendaftaran *{$nama}* sekarang berstatus: *{$ppdb->status}*.

Cek status lengkap:
{$link}
            ";
        }

        // ✅ Kirim WA
        Http::withHeaders([
            'Authorization' => $token
        ])->post("https://api.fonnte.com/send", [
            'target' => $nohp,
            'message' => trim($message),
        ]);
    }


    if (!function_exists('send_wa_ppdb_accepted')) {
        /**
         * Kirim WhatsApp ketika PPDB diterima.
         *
         * @param  \App\Models\Ppdb  $ppdb
         * @param  \App\Models\WaliSantri|null  $wali
         * @param  \App\Models\Siswa|null  $siswa
         * @param  \App\Models\Kelas|null  $kelas
         * @param  \App\Models\Asrama|null $asrama
         * @return bool
         */
        function send_wa_ppdb_accepted($ppdb, $wali = null, $siswa = null, $kelas = null, $asrama = null)
        {
            $token = setting('fonnte_token');
            if (!$token) {
                Log::warning('[WA] Gagal kirim: fonnte_token kosong di settings.');
                return false;
            }

            // target WA: gunakan nomor dari PPDB (wali)
            $target = $ppdb->no_hp ?: ($wali->no_hp ?? null);
            if (!$target) {
                Log::warning('[WA] Gagal kirim: nomor HP tidak tersedia.', ['ppdb_id' => $ppdb->id]);
                return false;
            }

            // normalisasi nomor
            if (!function_exists('normalize_phone')) {
                function normalize_phone($no)
                {
                    $no = preg_replace('/[^0-9+]/', '', $no);
                    if (str_starts_with($no, '0')) $no = '62' . substr($no, 1);
                    if (str_starts_with($no, '+')) $no = ltrim($no, '+');
                    return $no;
                }
            }
            $target = normalize_phone($target);

            $pesan = "🕌 *PPDB " . (setting('nama_pesantren', 'Pesantren') . "*\n\n") .
                "Assalamu’alaikum Wr Wb 🙏\n\n" .
                "Alhamdulillah, pendaftaran atas nama:\n" .
                "*{$ppdb->nama_lengkap}* (*{$ppdb->kode_pendaftaran}*)\n" .
                "telah *DITERIMA* ✅\n\n";

            if ($kelas)  $pesan .= "• Kelas: *{$kelas->nama_kelas}*\n";
            if ($asrama) $pesan .= "• Asrama: *{$asrama->nama_asrama}*\n";
            if ($siswa) $pesan .= "• NIS: *{$siswa->nis}*\n";

            $linkTrack = route('ppdb.track', ['nomor' => $ppdb->kode_pendaftaran]);
            $pesan .= "\nSilakan pantau info selanjutnya di tautan berikut:\n{$linkTrack}\n\n";
            $pesan .= "*Wassalamu’alaikum Wr Wb* 🌿";

            try {
                $resp = Http::withHeaders([
                    'Authorization' => $token,
                ])->asForm()->post('https://api.fonnte.com/send', [
                    'target'  => $target,
                    'message' => $pesan,
                ]);

                Log::info('[WA] Fonnte accepted response', [
                    'ppdb_id'  => $ppdb->id,
                    'target'   => $target,
                    'status'   => $resp->status(),
                    'body'     => $resp->body(),
                ]);

                return $resp->successful();
            } catch (\Throwable $e) {
                Log::error('[WA] Fonnte error: ' . $e->getMessage(), ['ppdb_id' => $ppdb->id]);
                return false;
            }
        }
    }
}
