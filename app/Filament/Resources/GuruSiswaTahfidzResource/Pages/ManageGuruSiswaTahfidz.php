<?php

namespace App\Filament\Resources\GuruSiswaTahfidzResource\Pages;

use App\Filament\Resources\GuruSiswaTahfidzResource;
use App\Models\GuruSiswaTahfidz;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions;
use Filament\Notifications\Notification;

class ManageGuruSiswaTahfidz extends ManageRecords
{
    protected static string $resource = GuruSiswaTahfidzResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Pembinaan Tahfidz')
                ->icon('heroicon-o-academic-cap')
                ->modalHeading('Tambah Guru & Santri Binaan')
                ->using(function (array $data): GuruSiswaTahfidz {
                    $guruId = $data['guru_id'] ?? null;
                    $rows   = $data['santri_mapping'] ?? [];

                    if (! $guruId || empty($rows)) {
                        Notification::make()
                            ->title('Data belum lengkap')
                            ->body('Pilih guru dan minimal satu santri.')
                            ->danger()
                            ->send();

                        // fallback: buat dummy 1 record biar tidak error fatal
                        return GuruSiswaTahfidz::firstOrCreate([
                            'guru_id'  => $guruId ?? 0,
                            'siswa_id' => 0,
                        ]);
                    }

                    $lastRecord  = null;
                    $insertCount = 0;
                    $skipCount   = 0;

                    foreach ($rows as $row) {
                        $siswaId = $row['siswa_id'] ?? null;
                        if (! $siswaId) {
                            continue;
                        }

                        // Hindari duplikat guru-siswa yang sama
                        $mapping = GuruSiswaTahfidz::firstOrCreate(
                            [
                                'guru_id'  => $guruId,
                                'siswa_id' => $siswaId,
                            ],
                            [
                                'keterangan' => $row['keterangan'] ?? null,
                            ]
                        );

                        if ($mapping->wasRecentlyCreated) {
                            $insertCount++;
                        } else {
                            $skipCount++;
                        }

                        $lastRecord = $mapping;
                    }

                    Notification::make()
                        ->title('Pembinaan tahfidz tersimpan')
                        ->body("Berhasil simpan {$insertCount} santri. {$skipCount} data duplikat dilewati.")
                        ->success()
                        ->send();

                    // CreateAction butuh 1 Model sebagai return
                    return $lastRecord ?? GuruSiswaTahfidz::latest()->first();
                }),
        ];
    }
}
