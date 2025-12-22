<?php

namespace App\Filament\Resources\DepositResource\Pages;

use App\Filament\Resources\DepositResource;
use App\Models\Siswa; // ✅ Model yang benar
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDeposit extends CreateRecord
{
    protected static string $resource = DepositResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['deposited_by'] = auth()->id();

        // default status
        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $siswa = $this->record->siswa; // ✅ relasi benar
        $amount = (float) $this->record->amount;

        if (!$siswa) {
            \Log::error("Deposit dibuat tapi siswa_id {$this->record->siswa_id} tidak ditemukan.");
            return;
        }

        // ✅ Tambah saldo jika status success
        if ($this->record->status === 'success') {

            $siswa->increment('saldo_tabungan', $amount);

            \Log::info("✅ Saldo siswa {$siswa->nama} ditambah Rp " . number_format($amount, 0, ',', '.') . " (via create deposit).");
        }

        // ✅ Kirim WA jika wali santri ada
        $wali = $siswa->wali; // ← ganti ini

        if ($wali && $wali->no_hp) {

            $pesan =
                "✅ *Top-up Saldo Berhasil*
Nama Siswa: *{$siswa->nama}*
Jumlah: *Rp " . number_format($amount, 0, ',', '.') . "*
Saldo Sekarang: *Rp " . number_format($siswa->saldo_tabungan, 0, ',', '.') . "*
Terima kasih 🙏";

            \App\Services\WhatsappService::sendMessage($wali->no_hp, $pesan);

            Notification::make()
                ->title('Notifikasi WA terkirim')
                ->success()
                ->send();
        }
    }
}
