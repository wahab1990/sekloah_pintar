<?php

namespace App\Filament\Resources\CetakRaporSmpResource\Pages;

use App\Filament\Resources\CetakRaporSmpResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;
use Illuminate\Support\Str;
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

class ListCetakRaporSmps extends ListRecords
{
    protected static string $resource = CetakRaporSmpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_kelas')
                ->label('Cetak Rapor Satu Kelas (SMP)')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->form([
                    \Filament\Forms\Components\Select::make('kelas_id')
                        ->label('Pilih Kelas SMP')
                        ->options(
                            \App\Models\Kelas::whereHas('lembaga', fn($q) => $q->where('jenis', 'smp'))
                                ->pluck('nama_kelas', 'id')
                        )
                        ->required()
                        ->searchable(),
                ])
                ->modalHeading('Cetak Rapor Kelas SMP')
                ->modalSubmitActionLabel('Cetak Sekarang')
                ->requiresConfirmation()
                ->action(fn(array $data) => static::cetakKelas($data['kelas_id'])),
        ];
    }

    public static function cetakKelas($kelasId)
{
    $siswas = \App\Models\Siswa::with(['kelas.guru', 'lembaga'])
        ->where('kelas_id', $kelasId)
        ->whereHas('lembaga', fn($q) => $q->where('jenis', 'smp'))
        ->get();

    if ($siswas->isEmpty()) {
        \Filament\Notifications\Notification::make()
            ->title('Tidak ada siswa di kelas ini.')
            ->danger()
            ->send();
        return;
    }

    \Storage::makeDirectory('temp');
    $yayasan = \App\Models\Yayasan::first();

    $zipFileName = 'rapor_smp_kelas_' . now()->format('Ymd_His') . '.zip';
    $zipPath = storage_path('app/public/' . $zipFileName);
    $zip = new \ZipArchive();

    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
        throw new \Exception('Tidak dapat membuat file ZIP.');
    }

    $tempFiles = [];

    foreach ($siswas as $siswa) {
        $lembaga = $siswa->lembaga;
        $setting = \App\Models\Setting::where('lembaga_id', $lembaga->id)->first();
        $tahunAjaran = $setting?->tahunAjaranAktif;

        // ✅ Wali kelas prioritas dari relasi kelas->guru
        $waliKelas = $siswa->kelas?->guru
            ?? \App\Models\Guru::where('lembaga_id', $lembaga->id)
                ->where('is_wali_kelas', true)
                ->where('kelas_id', $siswa->kelas_id)
                ->first();

        // ✅ Nilai Mapel
        $nilaiMapel = \App\Models\NilaiMapel::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran?->id)
            ->get();

        // ✅ Nilai Ekskul
        $nilaiEkskul = \App\Models\NilaiEkstrakurikuler::with('ekskul')
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran?->id)
            ->get();

        // ✅ Absensi
        $absensi = \App\Models\AbsensiSiswa::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran?->id)
            ->first();

        // ✅ Catatan wali
        $catatan = \App\Models\CatatanWali::where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->where('tahun_ajaran_id', $tahunAjaran?->id)
            ->first();

        // ✅ Deskripsi Ko-Kurikuler (perbaikan utama)
        $deskripsiKokurikuler = \App\Models\DeskripsiKokurikuler::query()
            ->where('siswa_id', $siswa->id)
            ->where('lembaga_id', $lembaga->id)
            ->when($tahunAjaran, fn($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->latest('updated_at') // ambil yang terbaru jika dobel
            ->first();

        // 🔹 Log bantu debug kalau tidak muncul
        \Log::info("Deskripsi Kokurikuler SMP", [
            'siswa' => $siswa->nama,
            'ada' => (bool) $deskripsiKokurikuler,
            'isi' => $deskripsiKokurikuler?->deskripsi,
        ]);

        // ✅ Buat PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('rapor.cetak_merdeka', [
            'siswa' => $siswa,
            'lembaga' => $lembaga,
            'yayasan' => $yayasan,
            'tahunAjaran' => $tahunAjaran,
            'waliKelas' => $waliKelas,
            'setting' => $setting,
            'nilaiMapel' => $nilaiMapel,
            'nilaiEkskul' => $nilaiEkskul,
            'absensi' => $absensi,
            'catatan' => $catatan,
            'deskripsiKokurikuler' => $deskripsiKokurikuler,
            'tipe' => 'smp',
        ])->setPaper('A4', 'portrait');

        // ✅ Nama file aman
        $safeName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $siswa->nama);
        $tempPdfPath = storage_path('app/temp/rapor_' . \Illuminate\Support\Str::slug($safeName) . '.pdf');
        $pdf->save($tempPdfPath);

        $tempFiles[] = $tempPdfPath;
        $zip->addFile($tempPdfPath, basename($tempPdfPath));
    }

    $zip->close();

    // Bersihkan file sementara
    register_shutdown_function(function () use ($tempFiles) {
        foreach ($tempFiles as $file) {
            if (is_file($file)) @unlink($file);
        }
    });

    \Filament\Notifications\Notification::make()
        ->title('Rapor SMP berhasil digenerate!')
        ->success()
        ->send();

    return response()->download($zipPath)->deleteFileAfterSend(true);
}

}
