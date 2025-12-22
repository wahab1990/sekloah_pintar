<?php

namespace App\Filament\Resources\CetakRaporSdResource\Pages;

use App\Filament\Resources\CetakRaporSdResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;
use App\Models\{
    Guru,
    Siswa,
    NilaiMapel,
    NilaiKokurikuler,
    NilaiEkstrakurikuler,
    AbsensiSiswa,
    CatatanWali,
    DeskripsiKokurikuler,
    Setting,
    Yayasan
};

class ListCetakRaporSds extends ListRecords
{
    protected static string $resource = CetakRaporSdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_kelas')
                ->label('Cetak Semua Rapor Satu Kelas')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\Select::make('kelas_id')
                        ->label('Pilih Kelas SD')
                        ->options(
                            \App\Models\Kelas::whereHas('lembaga', fn ($q) => $q->where('jenis', 'sd'))
                                ->pluck('nama_kelas', 'id')
                        )
                        ->required()
                        ->searchable(),
                ])
                ->modalHeading('Cetak Rapor Satu Kelas')
                ->modalSubmitActionLabel('Cetak Sekarang')
                ->requiresConfirmation()
                ->action(fn(array $data) => static::cetakKelas($data['kelas_id'])),
        ];
    }

    // ==============================
    // 📦 CETAK SELURUH RAPOR SATU KELAS
    // ==============================
    public static function cetakKelas($kelasId)
    {
        $siswas = Siswa::with(['kelas.guru', 'lembaga'])->where('kelas_id', $kelasId)->get();

        if ($siswas->isEmpty()) {
            Notification::make()
                ->title('Tidak ada siswa di kelas ini.')
                ->danger()
                ->send();
            return;
        }

        Storage::makeDirectory('temp');
        $yayasan = Yayasan::first();

        $zipFileName = 'rapor_kelas_' . now()->format('Ymd_His') . '.zip';
        $zipPath = storage_path('app/public/' . $zipFileName);
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Tidak dapat membuat file ZIP.');
        }

        $tempFiles = [];

        foreach ($siswas as $siswa) {
            $lembaga = $siswa->lembaga;
            $setting = Setting::where('lembaga_id', $lembaga->id)->first();
            $tahunAjaran = $setting?->tahunAjaranAktif;
            $waliKelas = $siswa->kelas?->guru
                ?? Guru::where('lembaga_id', $lembaga->id)
                    ->where('is_wali_kelas', true)
                    ->where('kelas_id', $siswa->kelas_id)
                    ->first();

            // Debug log wali kelas
            \Log::info("Wali kelas untuk {$siswa->nama}: " . ($waliKelas?->nama ?? 'tidak ditemukan'));

            // =================== Ambil Nilai ===================
            $nilaiMapel = NilaiMapel::with('mapel')
                ->where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->get();

            $nilaiKokurikuler = NilaiKokurikuler::with('kegiatan')
                ->where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->get();

            $nilaiEkskul = NilaiEkstrakurikuler::with('ekskul')
                ->where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->get();

            $absensi = AbsensiSiswa::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->first();

            $catatan = CatatanWali::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->first();

            $deskripsiKokurikuler = DeskripsiKokurikuler::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->first();

            // =================== Buat PDF ===================
            $pdf = Pdf::loadView('rapor.cetak_merdeka', [
                'siswa' => $siswa,
                'lembaga' => $lembaga,
                'yayasan' => $yayasan,
                'tahunAjaran' => $tahunAjaran,
                'waliKelas' => $waliKelas,
                'setting' => $setting,
                'nilaiMapel' => $nilaiMapel,
                'nilaiKokurikuler' => $nilaiKokurikuler,
                'nilaiEkskul' => $nilaiEkskul,
                'absensi' => $absensi,
                'catatan' => $catatan,
                'deskripsiKokurikuler' => $deskripsiKokurikuler,
            ])->setPaper('A4', 'portrait');

            $safeName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $siswa->nama);
            $tempPdfPath = storage_path('app/temp/rapor_' . Str::slug($safeName) . '.pdf');
            $pdf->save($tempPdfPath);
            $tempFiles[] = $tempPdfPath;
            $zip->addFile($tempPdfPath, basename($tempPdfPath));
        }

        $zip->close();

        // Hapus file sementara
        register_shutdown_function(function () use ($tempFiles) {
            foreach ($tempFiles as $file) {
                if (is_file($file)) @unlink($file);
            }
        });

        Notification::make()
            ->title('Rapor berhasil digenerate!')
            ->success()
            ->send();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}
