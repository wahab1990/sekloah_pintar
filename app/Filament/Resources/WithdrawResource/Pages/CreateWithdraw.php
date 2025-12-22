<?php

namespace App\Filament\Resources\WithdrawResource\Pages;

use App\Filament\Resources\WithdrawResource;
use App\Models\Siswa;
use App\Services\WhatsappService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateWithdraw extends CreateRecord
{
    protected static string $resource = WithdrawResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $siswa = Siswa::find($data['siswa_id']);

        if (!$siswa) {
            throw new \Exception('Siswa tidak ditemukan.');
        }

        // Validasi saldo sebelum create
        if ($siswa->saldo_tabungan < (float) $data['amount']) {
            throw new \Exception("Saldo siswa {$siswa->nama} tidak cukup untuk penarikan.");
        }

        $data['processed_by'] = auth()->id();
        return $data;
    }

    protected function afterCreate(): void
    {
        $siswa = $this->record->siswa;
        $amount  = (float) $this->record->amount;

        // Update saldo
        $siswa->saldo_tabungan = (float) $siswa->saldo_tabungan - $amount;
        $siswa->save();

        // Kirim WA
        try {
            $sent = WhatsappService::sendWithdrawMessage($siswa, $amount);

            if ($sent) {
                Notification::make()
                    ->title('Penarikan & WA sukses')
                    ->body("Penarikan Rp " . number_format($amount, 0, ',', '.') . " untuk {$siswa->nama} berhasil, notifikasi WA terkirim.")
                    ->success()
                    ->send();
            } else {
                Notification::make()
                    ->title('Penarikan sukses, WA gagal')
                    ->body('Saldo siswa sudah terupdate, namun notifikasi WA tidak terkirim. Cek Log WhatsApp.')
                    ->warning()
                    ->send();
            }
        } catch (\Throwable $e) {
            Log::error('Gagal kirim WA withdraw', ['err' => $e->getMessage()]);

            Notification::make()
                ->title('Penarikan sukses, WA error')
                ->body('Saldo siswa sudah terupdate, tapi terjadi error saat kirim WA. Lihat log aplikasi.')
                ->danger()
                ->send();
        }
    }
}
