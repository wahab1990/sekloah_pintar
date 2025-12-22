<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class GenerateSPPBulananCommand extends Command
{
    protected $signature = 'generate:spp 
        {--amount=250000 : Nominal SPP per siswa} 
        {--month= : Bulan dalam format YYYY-MM (otomatis bulan sekarang jika kosong)}';

    protected $description = 'Generate tagihan SPP bulanan untuk semua siswa';

    public function handle()
    {
        $amount = (int) $this->option('amount');
        $month = $this->option('month') ?? now()->format('Y-m');
         $periode = now()->year . '/' . (now()->year + 1);

        $this->info("🔄 Membuat tagihan SPP untuk bulan {$periode}...");

        $siswas = Siswa::all();
        $count = 0;

        foreach ($siswas as $siswa) {
            // Cegah duplikasi tagihan di bulan yang sama
            $exists = Tagihan::where('siswa_id', $siswa->id)
                ->where('jenis', 'like', "%SPP%{$periode}%")
                ->exists();

            if ($exists) continue;

            Tagihan::create([
                'siswa_id' => $siswa->id,
                'kode_tagihan' => 'SPP-' . now()->format('Ym') . '-' . $siswa->id,
                'jenis' => "SPP {$periode}",
                'tipe' => 'bebas',
                'tanggal_tagih' => now(),
                'jumlah' => $amount,
                'dibayar' => 0,
                'status' => 'belum_bayar',
                'periode' => $periode,
            ]);

            $count++;

            // Kirim notifikasi WA (opsional)
            try {
                $fonnteKey = config('services.fonnte.token');
                if ($fonnteKey && $siswa->orangtua_phone) {
                    Http::withHeaders(['Authorization' => $fonnteKey])->post('https://api.fonnte.com/send', [
                        'target' => $siswa->orangtua_phone,
                        'message' => "📢 Tagihan SPP bulan *{$periode}* sebesar *Rp" . number_format($amount, 0, ',', '.') . "* telah dibuat untuk *{$siswa->nama}*. Mohon segera dibayar.",
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning("Fonnte WA gagal dikirim ke {$siswa->nama}: " . $e->getMessage());
            }
        }

        $this->info("✅ Berhasil membuat {$count} tagihan SPP untuk bulan {$periode}");
        return Command::SUCCESS;
    }
}
