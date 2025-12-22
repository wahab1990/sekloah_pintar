<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CetakRaporMadinResource\Pages;
use App\Models\Siswa;
use App\Models\NilaiMapel;
use App\Models\NilaiKepribadian;
use App\Models\NilaiEkstrakurikuler;
use App\Models\AbsensiSiswa;
use App\Models\CatatanWali;
use App\Models\Setting;
use App\Models\Yayasan;
use App\Models\Guru;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class CetakRaporMadinResource extends Resource
{
    protected static ?string $model = Siswa::class;
    protected static ?string $navigationGroup = 'Cetak Rapor';
    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationLabel = 'Madrasah Diniyah';
    protected static ?int $navigationSort = 11;
    
public static function canViewAny(): bool
{
    return false;
}

    // 🔒 Tampilkan hanya untuk admin yayasan
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isYayasan() ?? false;
    }

    // ================================
    // 🔍 QUERY UTAMA
    // ================================
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        if ($user?->isAdminLembaga() && $user->lembaga_id) {
            $query->whereHas('lembaga', fn($q) => 
                $q->where('id', $user->lembaga_id)->where('jenis', 'madin')
            );
        } else {
            $query->whereHas('lembaga', fn($q) => 
                $q->where('jenis', 'madin')
            );
        }

        return $query->with(['lembaga', 'kelas']);
    }

    // ================================
    // 📋 TABEL FILAMENT
    // ================================
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Siswa')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nisn')
                    ->label('NISN'),
                Tables\Columns\TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()?->isYayasan()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kelas_id')
                    ->label('Filter Kelas')
                    ->relationship('kelas', 'nama_kelas')
                    ->searchable(),
            ])
            ->actions([
                Action::make('cetak')
                    ->label('Cetak Rapor')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('guru.rapor.cetak.madin', $record->id))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('cetak_massal')
                    ->label('Cetak Rapor Massal')
                    ->icon('heroicon-o-archive-box-arrow-down')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->action(fn(Collection $records) => static::cetakMassal($records))
                    ->deselectRecordsAfterCompletion(),
            ]);
    }

    // ================================
    // 🧾 CETAK MASSAL
    // ================================
    public static function cetakMassal(Collection $records)
    {
        Storage::makeDirectory('temp');
        $yayasan = Yayasan::first();

        $zipFileName = 'rapor_madin_' . now()->format('Ymd_His') . '.zip';
        $zipPath = storage_path('app/public/' . $zipFileName);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception('Tidak dapat membuat file ZIP.');
        }

        $tempFiles = [];

        foreach ($records as $siswa) {
            // Pastikan relasi lengkap
            $siswa->loadMissing(['kelas.guru', 'lembaga']);
            $lembaga = $siswa->lembaga;
            $setting = Setting::where('lembaga_id', $lembaga->id)->first();
            $tahunAjaran = $setting?->tahunAjaranAktif ?? \App\Models\TahunAjaran::where('aktif', 1)->latest('id')->first();

            // Wali Kelas / Ustadz
            $waliKelas = $siswa->kelas?->guru
                ?? Guru::where('lembaga_id', $lembaga->id)
                    ->where('is_wali_kelas', true)
                    ->where('kelas_id', $siswa->kelas_id)
                    ->first();

            // Nilai Mapel
            $nilaiMapel = NilaiMapel::with('mapel')
                ->where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->where('tahun_ajaran_id', $tahunAjaran?->id)
                ->get();

            // Nilai Kepribadian
            $nilaiKepribadian = NilaiKepribadian::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->where('tahun_ajaran_id', $tahunAjaran?->id)
                ->orderBy('aspek')
                ->get();

            // Nilai Ekstrakurikuler (Tahsin/Tahfidz)
            $nilaiEkskul = NilaiEkstrakurikuler::with('ekskul')
                ->where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->where('tahun_ajaran_id', $tahunAjaran?->id)
                ->get();

            // Absensi
            $absensi = AbsensiSiswa::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->where('tahun_ajaran_id', $tahunAjaran?->id)
                ->first();

            // Catatan Wali
            $catatan = CatatanWali::where('siswa_id', $siswa->id)
                ->where('lembaga_id', $lembaga->id)
                ->where('tahun_ajaran_id', $tahunAjaran?->id)
                ->first();

            // Buat PDF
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

        // Hapus PDF temp otomatis
        register_shutdown_function(function () use ($tempFiles) {
            foreach ($tempFiles as $file) {
                if (is_file($file)) @unlink($file);
            }
        });

        // Download ZIP
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    // ================================
    // 📄 HALAMAN
    // ================================
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCetakRaporMadins::route('/'),
        ];
    }
}
