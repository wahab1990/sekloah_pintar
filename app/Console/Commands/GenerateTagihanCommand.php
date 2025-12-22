<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\Tagihan;

class GenerateTagihanCommand extends Command
{
    protected $signature = 'generate:tagihan 
        {jenis : Jenis tagihan, misal: SPP Oktober 2025}
        {--jumlah=0 : Nominal tagihan}
        {--tipe=bebas : Tipe tagihan (bebas|cicilan)}
        {--cicilan=0 : Jumlah cicilan jika tipe=cicilan}';

    protected $description = 'Generate tagihan massal untuk semua siswa';

    public function handle()
    {
        $jenis = $this->argument('jenis');
        $jumlah = (int) $this->option('jumlah');
        $tipe = $this->option('tipe');
        $totalCicilan = (int) $this->option('cicilan');

        if ($jumlah <= 0) {
            $this->error('Nominal tagihan (--jumlah) harus lebih besar dari 0.');
            return Command::FAILURE;
        }

        $siswas = Siswa::all();
        if ($siswas->isEmpty()) {
            $this->warn('Tidak ada siswa terdaftar.');
            return Command::SUCCESS;
        }

        $this->info("Membuat tagihan '{$jenis}' untuk {$siswas->count()} siswa...");

        foreach ($siswas as $siswa) {
            Tagihan::create([
                'siswa_id' => $siswa->id,
                'kode_tagihan' => 'TAG-' . now()->format('YmdHis') . '-' . $siswa->id,
                'jenis' => $jenis,
                'tipe' => $tipe,
                'total_cicilan' => $tipe === 'cicilan' ? $totalCicilan : null,
                'tanggal_tagih' => now(),
                'jumlah' => $jumlah,
                'dibayar' => 0,
                'status' => 'belum_bayar',
                'periode' => $periode ?? (now()->year . '/' . (now()->year + 1)), // ✅ tambahkan baris ini
            ]);
        }

        $this->info('✅ Tagihan massal berhasil dibuat!');
        return Command::SUCCESS;
    }
}
