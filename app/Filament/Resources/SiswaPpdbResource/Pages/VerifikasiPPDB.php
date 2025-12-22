<?php

namespace App\Filament\Resources\SiswaPpdbResource\Pages;

use App\Models\SiswaPpdb;
use App\Models\Siswa;
use App\Models\Yayasan;
use Filament\Notifications\Notification;
use App\Helpers\Fonnte;

class VerifikasiPPDB
{
    private static function yayasanNama(): string
    {
        return Yayasan::first()?->nama ?? 'PPDB Sekolah';
    }

    /** 1️⃣ Baru ➜ Proses Verifikasi */
    public static function verifikasi(SiswaPpdb $record)
    {
        $record->update(['status' => 'proses_verifikasi']);

        self::whatsapp($record,
            "📌 *Verifikasi PPDB - ".self::yayasanNama()."*".
            "\n\nBerkas Ananda *{$record->nama_lengkap}* sedang diverifikasi."
        );

        Notification::make()->title('Berkas sedang diverifikasi')->success()->send();
    }

    /** 2️⃣ Tes ➜ Lulus */
    public static function lulus(SiswaPpdb $record)
    {
        $record->update(['status' => 'lulus']);

        self::whatsapp($record,
            "🎉 *Pengumuman Kelulusan - ".self::yayasanNama()."*".
            "\n\nAnanda *{$record->nama_lengkap}* dinyatakan *LULUS* seleksi PPDB."
        );

        Notification::make()->title('Lulus Seleksi')->success()->send();
    }

    /** ❌ Tes ➜ Tidak Lulus */
    public static function gagal(SiswaPpdb $record, string $alasan)
    {
        $record->update([
            'status' => 'gagal',
            'catatan_seleksi' => $alasan,
        ]);

        self::whatsapp($record,
            "❌ *Tidak Lulus Seleksi*".
            "\n\nAnanda *{$record->nama_lengkap}* belum diterima."
            ."\n\nCatatan:\n{$alasan}"
        );

        Notification::make()->title('Tidak Lulus')->danger()->send();
    }

    /** 3️⃣ Daftar Ulang ➜ Finalisasi */
    public static function finalisasi(SiswaPpdb $record, array $data)
    {
        if ($record->status !== 'daftar_ulang') {
            return Notification::make()
                ->title('Tahap sebelumnya belum selesai!')
                ->danger()
                ->send();
        }

        $nis = 'NS' . str_pad(Siswa::max('id') + 1, 5, '0', STR_PAD_LEFT);
        $pin = rand(100000, 999999);

        Siswa::create([
            'nama'          => $record->nama_lengkap,
            'nik'           => $record->nik,
            'jenis_kelamin' => $record->jenis_kelamin,
            'lembaga_id'    => $record->lembaga_id,
            'kelas_id'      => $data['kelas_id'],
            'asrama_id'     => $data['asrama_id'],
            'alamat'        => $record->alamat,
            'pin'           => bcrypt($pin),
            'nis'           => $nis,
            'status'        => 'aktif',
        ]);

        $record->update(['status' => 'selesai']);

        Notification::make()
            ->title('Finalisasi Berhasil — Siswa Resmi Dibuat!')
            ->success()
            ->send();

        self::whatsapp($record,
            "🎓 *Selamat Bergabung di ".self::yayasanNama()."*".
            "\n\nAnanda *{$record->nama_lengkap}* resmi menjadi siswa aktif."
            ."\n\n🆔 *NIS*: {$nis}"
            ."\n🔑 *PIN*: {$pin}"
            ."\n\nSimpan data ini baik-baik ya!"
        );
    }


    /** 🔔 Helper Kirim WA pakai App\Helpers\Fonnte */
    private static function whatsapp($record, string $message): void
    {
        if (!$record->wali?->no_hp) return;

        $response = Fonnte::send($record->wali->no_hp, $message);

        if (!($response['status'] ?? false)) {
            \Log::warning('[WA GAGAL KIRIM]', $response);
        }
    }
}
