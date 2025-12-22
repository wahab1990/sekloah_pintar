<?php

namespace App\Filament\Resources\DepositResource\Pages;

use App\Filament\Resources\DepositResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditDeposit extends EditRecord
{
    protected static string $resource = DepositResource::class;

    protected function afterSave(): void
    {
        $siswa = $this->record->siswa;
        $amount = (float) $this->record->amount;

        if (!$siswa) {
            \Log::error("Edit deposit gagal: siswa ID {$this->record->siswa_id} tidak ditemukan.");
            return;
        }

        // ============================
        // CEGAH PENAMBAHAN SALDO GANDA
        // ============================
        $statusLama = $this->record->getOriginal('status');
        $statusBaru = $this->record->status;

        // Hanya jika status berubah dari BUKAN success → success
        if ($statusLama !== 'success' && $statusBaru === 'success') {

            // Tambah saldo
            $siswa->increment('saldo_tabungan', $amount);

            \Log::info("Saldo siswa {$siswa->nama} bertambah Rp "
                . number_format($amount, 0, ',', '.') . " (verifikasi deposit).");

            // Kirim WA
            $wali = $siswa->wali;
            if ($wali && $wali->no_hp) {
                $pesan =
                    "✅ *Top-up Saldo Diverifikasi*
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
}
