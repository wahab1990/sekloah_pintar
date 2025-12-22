<?php

namespace App\Filament\Resources\CetakRaporMadinResource\Pages;

use App\Filament\Resources\CetakRaporMadinResource;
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
    NilaiKepribadian,
    NilaiEkstrakurikuler,
    AbsensiSiswa,
    CatatanWali,
    Setting,
    Yayasan
};

class ListCetakRaporMadins extends ListRecords
{
    protected static string $resource = CetakRaporMadinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_kelas')
                ->label('Cetak Semua Rapor Satu Kelas')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\Select::make('kelas_id')
                        ->label('Pilih Kelas Madin')
                        ->options(
                            \App\Models\Kelas::whereHas('lembaga', fn($q) => $q->where('jenis', 'madin'))
                                ->pluck('nama_kelas', 'id')
                        )
                        ->required()
                        ->searchable(),
                ])
                ->modalHeading('Cetak Rapor Satu Kelas (Madrasah Diniyah)')
                ->modalSubmitActionLabel('Cetak Sekarang')
                ->requiresConfirmation()
                ->action(fn(array $data) => static::cetakKelas($data['kelas_id'])),
        ];
    }

    // ==============================
    // 📦 CETAK RAPOR SATU KELAS MADIN
    // ==============================
    public static function cetakKelas($kelasId)
    {
        $siswas = Siswa::with(['kelas.guru', 'lembaga'])
            ->where('kelas_id', $kelasId)
            ->get();

        if ($siswas->isEmpty()) {
            Notification::make()
                ->title('Tidak ada siswa di kelas ini.')
                ->danger()
                ->send();
            return;
        }

        Storage::makeDirectory('temp');
        $yayasan = Yayasan::first();

        $zipFileName = 'rapor_madin_kelas_' . now()->format('Ymd_His') . '.zip';
        $zipPath = storage_path('app/public/' . $zipFileName);
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Tidak dapat membuat file ZIP.');
        }

        $tempFiles = [];

        foreach ($siswas as $siswa) {
            $lembaga = $siswa->lembaga;
            $setting = Setting::where('lembaga_id', $lembaga->id)->first();
            $tahunAjaran = $setting?->tahunAjaranAktif ?? \App\Models\TahunAjaran::where('aktif', 1)->latest('id')->first();

            $waliKelas = $siswa->kelas?->guru
                ?? Guru::where('lembaga_id', $lembaga->id)
                    ->where('is_wali_kelas', true)
                    ->where('kelas_id', $siswa->kelas_id)
                    ->first();

            // =================== Ambil Nilai ===================
            $nilaiMapel = NilaiMapel::with('mapel')
                ->where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->get();

            $nilaiKepribadian = NilaiKepribadian::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
                ->orderBy('aspek')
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

            // =================== Buat PDF ===================
            $pdf = Pdf::loadView('rapor.cetak_madin', [
                'siswa' => $siswa,
                'lembaga' => $lembaga,
                'yayasan' => $yayasan,
                'tahunAjaran' => $tahunAjaran,
                'waliKelas' => $waliKelas,
                'setting' => $setting,
                'nilaiMapel' => $nilaiMapel,
                'nilaiKepribadian' => $nilaiKepribadian,
                'nilaiEkskul' => $nilaiEkskul,
                'absensi' => $absensi,
                'catatan' => $catatan,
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
            ->title('Rapor Madin berhasil digenerate!')
            ->success()
            ->send();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}
