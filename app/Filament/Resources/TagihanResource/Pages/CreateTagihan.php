<?php

namespace App\Filament\Resources\TagihanResource\Pages;

use App\Filament\Resources\TagihanResource;
use App\Models\Tagihan;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Setting;
use App\Models\TahunAjaran;
use App\Models\JenisTagihan;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class CreateTagihan extends CreateRecord
{
    protected static string $resource = TagihanResource::class;

    /**
     * =================================================
     * MUTATE FORM DATA (VALIDASI SAJA, BUKAN LOGIC)
     * =================================================
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Tahun ajaran aktif WAJIB
        $tahunAjaran = TahunAjaran::where('aktif', 1)->firstOrFail();
        $data['tahun_ajaran_id'] = $tahunAjaran->id;

        if ($data['tipe'] === 'bulanan') {
            if (empty($data['bulan']) || empty($data['tahun'])) {
                throw new \Exception('Bulan dan Tahun wajib diisi untuk tagihan bulanan.');
            }
        }

        // Jangan set periode di sini
        unset($data['periode']);

        return $data;
    }

    /**
     * =================================================
     * HANDLE CREATE — SUPPORT SEMUA BULAN (01–12)
     * =================================================
     */
    protected function handleRecordCreation(array $data): Model
{
    return DB::transaction(function () use ($data) {

        // 🔒 PENTING: buang field form
        unset($data['bulan'], $data['tahun'], $data['periode']);

        $jenis = JenisTagihan::findOrFail($data['jenis_tagihan_id']);
        $tahunAjaran = TahunAjaran::where('aktif', 1)->firstOrFail();

        // ============================
        // TENTUKAN BULAN YANG DIGENERATE
        // ============================
        if ($data['tipe'] === 'bulanan') {
            $bulanList = ($data['bulan'] ?? null) === 'all'
                ? collect(range(1, 12))->map(fn ($b) => str_pad($b, 2, '0', STR_PAD_LEFT))
                : collect([$data['bulan'] ?? null]);
        } else {
            $bulanList = collect([null]);
        }

        $firstTagihan = null;
        $createdCount = 0;

        foreach ($bulanList as $bulan) {

            $periode = $data['tipe'] === 'bulanan'
                ? request('tahun') . '-' . $bulan
                : null;

            // 🔒 Anti duplikasi
            if ($periode) {
                $exists = Tagihan::where('siswa_id', $data['siswa_id'])
                    ->where('jenis_tagihan_id', $data['jenis_tagihan_id'])
                    ->where('periode', $periode)
                    ->exists();

                if ($exists) {
                    continue;
                }
            }

            $tagihan = Tagihan::create([
                'lembaga_id'        => $data['lembaga_id'] ?? null,
                'tahun_ajaran_id'   => $tahunAjaran->id,
                'siswa_id'          => $data['siswa_id'],
                'jenis_tagihan_id'  => $jenis->id,
                'jenis'             => $jenis->nama,
                'kode_tagihan'      => 'TAG-' . now()->format('YmdHis') . ($bulan ? "-{$bulan}" : ''),
                'tipe'              => $data['tipe'],
                'total_cicilan'     => $data['tipe'] === 'angsuran' ? $jenis->total_cicilan : null,
                'tanggal_tagih'     => now(),
                'jumlah'            => $data['jumlah'],
                'dibayar'           => 0,
                'status'            => 'belum_bayar',
                'periode'           => $periode, // ✅ PASTI YYYY-MM
            ]);

            $createdCount++;
            $firstTagihan ??= $tagihan;

            $this->notifyFilament($tagihan);
            $this->sendWaTagihan($tagihan->siswa, $tagihan);
        }

        if (! $firstTagihan) {
            throw new \Exception('Tidak ada tagihan baru yang dibuat (semua bulan sudah ada).');
        }

        if ($createdCount > 1) {
            FilamentNotification::make()
                ->title('Tagihan Bulanan Dibuat')
                ->body("Berhasil membuat {$createdCount} tagihan bulanan.")
                ->success()
                ->send();
        }

        return $firstTagihan;
    });
}

    /**
     * ============================
     * NOTIFIKASI FILAMENT
     * ============================
     */
    private function notifyFilament(Tagihan $tagihan): void
    {
        FilamentNotification::make()
            ->title('Tagihan Dibuat')
            ->body("{$tagihan->jenis} ({$tagihan->periode}) untuk {$tagihan->siswa->nama}")
            ->success()
            ->send();
    }

    /**
     * ============================
     * WHATSAPP FONNTE
     * ============================
     */
    private function sendWaTagihan(Siswa $siswa, Tagihan $tagihan): void
    {
        if (empty($siswa->orangtua_phone)) return;

        $setting = Setting::getSettings();
        if (! $setting || ! $setting->fonnte_aktif || ! $setting->fonnte_token) return;

        $message =
            "Halo *{$siswa->orangtua_nama}*\n\n" .
            "Tagihan *{$tagihan->jenis}* ({$tagihan->periode})\n" .
            "Atas nama *{$siswa->nama}*\n" .
            "Nominal: *Rp " . number_format($tagihan->jumlah, 0, ',', '.') . "*\n\n" .
            "Terima kasih.";

        $phone = preg_replace('/[^0-9]/', '', $siswa->orangtua_phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        try {
            Http::withHeaders([
                'Authorization' => $setting->fonnte_token,
            ])->post('https://api.fonnte.com/send', [
                'target'  => $phone,
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            Log::error('Fonnte Error: ' . $e->getMessage());
        }
    }

    /**
     * NONAKTIFKAN NOTIFIKASI DEFAULT
     */
    protected function getCreatedNotification(): ?FilamentNotification
    {
        return null;
    }

    /**
     * REDIRECT
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
