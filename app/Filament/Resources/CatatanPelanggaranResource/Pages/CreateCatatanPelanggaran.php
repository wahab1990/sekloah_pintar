<?php

namespace App\Filament\Resources\CatatanPelanggaranResource\Pages;

use App\Filament\Resources\CatatanPelanggaranResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Siswa;
use App\Models\Pelanggaran;
use App\Helpers\Fonnte; // ✅ Import
use Carbon\Carbon; // ✅ Import

class CreateCatatanPelanggaran extends CreateRecord
{
    protected static string $resource = CatatanPelanggaranResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $siswa = Siswa::find($data['siswa_id']);
        $pelanggaran = Pelanggaran::find($data['pelanggaran_id']);

        // ✅ Pastikan nilai poin mengikuti tabel pelanggaran
        $data['poin'] = $pelanggaran->poin ?? $data['poin'] ?? 0;

        // ✅ Tanggal fallback jika tidak diisi
        $tanggal = isset($data['tanggal'])
            ? Carbon::parse($data['tanggal'])
            : now();

        // ✅ Format tanggal
        $tgl = $tanggal->translatedFormat('d F Y H:i');

        // ✅ Nomor HP aman → fallback ke hp siswa
        $waliHp = $siswa->wali->no_hp ?? $siswa->no_hp ?? null;

        if ($waliHp) {
            Fonnte::send(
                $waliHp,
                "⚠️ *Pelanggaran Disiplin Tercatat*\n\n" .
                "👤 Santri : *{$siswa->nama}*\n" .
                "📌 Pelanggaran : *{$pelanggaran->nama_pelanggaran}*\n" .
                "🏷 Poin : {$data['poin']}\n" .
                "🕒 Tanggal : {$tgl}\n\n" .
                "Mohon perhatian bersama 🙏"
            );
        }

        // ✅ Auto set petugas jika login (Filament)
        if (auth()->check()) {
            $data['petugas_id'] = auth()->id();
        }

        // ✅ Simpan tanggal yang sudah diformat Carbon
        $data['tanggal'] = $tanggal;

        return $data;
    }
}
