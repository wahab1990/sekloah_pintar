<?php

namespace App\Filament\Resources\WhatsappSettingResource\Pages;

use App\Filament\Resources\WhatsappSettingResource;
use App\Services\WhatsappService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms; // tambahkan di atas

class EditWhatsappSetting extends EditRecord
{
    protected static string $resource = WhatsappSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('testKirim')
                ->label('Tes Kirim WA')
                ->icon('heroicon-o-paper-airplane')
                ->requiresConfirmation()
                ->form([
                    Forms\Components\TextInput::make('target')
                        ->label('Nomor Tujuan')
                        ->placeholder('62xxxxxxxxxx')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $pesan = "Ini pesan percobaan dari sistem kantin sekolah.";
                    $berhasil = \App\Services\WhatsappService::sendMessage($data['target'], $pesan);

                    if ($berhasil) {
                        \Filament\Notifications\Notification::make()
                            ->title('Pesan terkirim')
                            ->body("Pesan WA berhasil dikirim ke {$data['target']}")
                            ->success()
                            ->send();
                    } else {
                        \Filament\Notifications\Notification::make()
                            ->title('Gagal')
                            ->body("Pesan WA tidak terkirim. Periksa API token / nomor.")
                            ->danger()
                            ->send();
                    }
                }),

        ];
    }
}
