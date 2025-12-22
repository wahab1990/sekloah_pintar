<?php

namespace App\Filament\Resources\TagihanResource\Pages;

use App\Filament\Resources\TagihanResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\JenisTagihan;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Filament\Tables\Actions\Action;


class ListTagihans extends ListRecords
{
    protected static string $resource = TagihanResource::class;

    // ============================================================
    // 🧾 HEADER ACTIONS (CREATE + GENERATE + KIRIM WA MASSAL)
    // ============================================================
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            // ======================================================
            // 🔹 KIRIM TAGIHAN VIA WHATSAPP (berdasarkan filter)
            // ======================================================
            Actions\Action::make('kirim_wa')
                ->label('Kirim Tagihan via WA')
                ->icon('heroicon-o-chat-bubble-bottom-center-text')
                ->color('success')
                ->form([
                    Forms\Components\Select::make('kelas_id')
                        ->label('Pilih Kelas')
                        ->options(Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                        ->searchable()
                        ->placeholder('Semua Kelas (Opsional)'),

                    Forms\Components\Select::make('jenis_tagihan_id')
                        ->label('Jenis Tagihan')
                        ->options(JenisTagihan::orderBy('nama')->pluck('nama', 'id'))
                        ->searchable()
                        ->placeholder('Semua Jenis Tagihan (Opsional)'),

                    Forms\Components\Select::make('periode')
                        ->label('Periode')
                        ->options(
                            Tagihan::select('periode')->distinct()->pluck('periode', 'periode')
                        )
                        ->searchable()
                        ->placeholder('Semua Periode (Opsional)'),
                ])
                ->requiresConfirmation()
                ->modalHeading('Kirim Tagihan Massal via WhatsApp')
                ->modalSubmitActionLabel('Kirim Sekarang')
                ->action(function (array $data) {
                    // Ambil semua tagihan sesuai filter
                    $query = Tagihan::query()
                        ->with(['siswa.kelas', 'siswa.wali', 'jenisTagihan']);

                    if (!empty($data['kelas_id'])) {
                        $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $data['kelas_id']));
                    }
                    if (!empty($data['jenis_tagihan_id'])) {
                        $query->where('jenis_tagihan_id', $data['jenis_tagihan_id']);
                    }
                    if (!empty($data['periode'])) {
                        $query->where('periode', $data['periode']);
                    }

                    $tagihans = $query->get();
                    if ($tagihans->isEmpty()) {
                        Notification::make()
                            ->title('Tidak ada tagihan yang ditemukan untuk dikirim.')
                            ->warning()
                            ->send();
                        return;
                    }

                    $kirim = 0;

                    foreach ($tagihans as $record) {
                        $siswa = $record->siswa;

                        // ✅ Validasi relasi wali & nomor
                        if (!$siswa || !$siswa->wali || empty($siswa->wali->no_hp)) {
                            Log::warning("Tagihan {$record->id}: Tidak bisa kirim WA (wali tidak ditemukan)");
                            continue;
                        }

                        $kelasNama = $siswa->kelas?->nama_kelas ?? '-';
                        $jenisNama = $record->jenisTagihan?->nama ?? '-';

                        $progress = round(($record->dibayar / max($record->jumlah, 1)) * 100, 2);
                        $progressText = "Progress: *{$progress}%* (Rp " . number_format($record->dibayar, 0, ',', '.') . " dari Rp " . number_format($record->jumlah, 0, ',', '.') . ")";

                        $pesan = "📢 *INFORMASI TAGIHAN SEKOLAH*\n\n" .
                            "Nama: *{$siswa->nama}*\n" .
                            "Kelas: *{$kelasNama}*\n" .
                            "Jenis Tagihan: *{$jenisNama}*\n" .
                            "Periode: *{$record->periode}*\n" .
                            "Total: *Rp " . number_format($record->jumlah, 0, ',', '.') . "*\n" .
                            "Status: *" . strtoupper($record->status) . "*\n\n" .
                            "{$progressText}\n\n" .
                            "Silakan lakukan pembayaran sebelum jatuh tempo.\n" .
                            "Terima kasih 🙏";


                        \App\Services\WhatsappService::sendMessage($siswa->wali->no_hp, $pesan);
                        $kirim++;
                    }

                    Notification::make()
                        ->title("Berhasil mengirim {$kirim} pesan tagihan via WhatsApp")
                        ->success()
                        ->send();
                }),

            // ======================================================
            // 🔹 GENERATE TAGIHAN MASSAL
            // ======================================================
            Actions\Action::make('generateTagihan')
                ->label('Generate Tagihan Massal')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->modalHeading('Generate Tagihan Massal')
                ->modalSubmitActionLabel('Generate Sekarang')
                ->requiresConfirmation()

                // =========================
                // FORM ACTION
                // =========================
                ->form([

                    Forms\Components\Select::make('jenis_tagihan_id')
                        ->label('Jenis Tagihan')
                        ->options(JenisTagihan::orderBy('nama')->pluck('nama', 'id'))
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($set, $state) {
                            $jenis = JenisTagihan::find($state);
                            if ($jenis) {
                                $set('jumlah', $jenis->nominal_default);
                                $set('tipe', $jenis->tipe);
                                $set('total_cicilan', $jenis->total_cicilan);
                            }
                        }),

                    Forms\Components\Select::make('kelas_id')
                        ->label('Kelas')
                        ->options(Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                        ->searchable()
                        ->placeholder('Semua Kelas'),

                    // =========================
                    // PERIODE (KHUSUS BULANAN)
                    // =========================
                    Forms\Components\Toggle::make('semua_bulan')
                        ->label('Generate untuk Semua Bulan')
                        ->default(false)
                        ->visible(fn($get) => $get('tipe') === 'bulanan'),

                    Forms\Components\Select::make('bulan')
                        ->label('Bulan')
                        ->options([
                            '01' => 'Januari',
                            '02' => 'Februari',
                            '03' => 'Maret',
                            '04' => 'April',
                            '05' => 'Mei',
                            '06' => 'Juni',
                            '07' => 'Juli',
                            '08' => 'Agustus',
                            '09' => 'September',
                            '10' => 'Oktober',
                            '11' => 'November',
                            '12' => 'Desember',
                        ])
                        ->visible(fn($get) => $get('tipe') === 'bulanan' && ! $get('semua_bulan'))
                        ->required(fn($get) => $get('tipe') === 'bulanan' && ! $get('semua_bulan'))
                        ->searchable()
                        ->placeholder('Pilih Bulan'),

                    Forms\Components\Select::make('tahun')
                        ->label('Tahun')
                        ->options(
                            fn() =>
                            collect(range(now()->year - 1, now()->year + 1))
                                ->mapWithKeys(fn($y) => [$y => $y])
                        )
                        ->visible(fn($get) => $get('tipe') === 'bulanan')
                        ->required(fn($get) => $get('tipe') === 'bulanan'),

                    // =========================
                    // NOMINAL
                    // =========================
                    Forms\Components\TextInput::make('jumlah')
                        ->label('Nominal Tagihan')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),

                    // =========================
                    // TIPE (AUTO DARI JENIS)
                    // =========================
                    Forms\Components\Select::make('tipe')
                        ->label('Tipe Tagihan')
                        ->options([
                            'bulanan'  => 'Bulanan (Wajib Lunas)',
                            'angsuran' => 'Angsuran / Cicilan',
                        ])
                        ->disabled()
                        ->required(),

                    Forms\Components\TextInput::make('total_cicilan')
                        ->label('Jumlah Cicilan')
                        ->numeric()
                        ->visible(fn($get) => $get('tipe') === 'angsuran'),
                ])

                // =========================
                // ACTION LOGIC
                // =========================
                ->action(function (array $data): void {

                    DB::beginTransaction();

                    try {
                        // 🔒 Tahun Ajaran Aktif
                        $tahunAjaran = TahunAjaran::where('aktif', 1)->firstOrFail();

                        // 🔒 Jenis Tagihan
                        $jenis = JenisTagihan::findOrFail($data['jenis_tagihan_id']);

                        // ============================
                        // 🔥 TENTUKAN BULAN (FIX UTAMA)
                        // ============================
                        $tahun      = $data['tahun'] ?? null;
                        $bulanInput = $data['bulan'] ?? null; // null = semua bulan

                        if ($jenis->tipe === 'bulanan') {
                            $bulanList = empty($bulanInput)
                                ? collect(['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'])
                                : collect([$bulanInput]);
                        } else {
                            $bulanList = collect([null]);
                        }

                        // ============================
                        // 🔒 Ambil siswa
                        // ============================
                        $query = Siswa::query();

                        if (! empty($data['kelas_id'])) {
                            $query->where('kelas_id', $data['kelas_id']);
                        }

                        $siswas = $query->get();

                        if ($siswas->isEmpty()) {
                            Notification::make()
                                ->title('Tidak ada siswa ditemukan')
                                ->warning()
                                ->send();
                            DB::rollBack();
                            return;
                        }

                        $count = 0;

                        // ============================
                        // 🔁 LOOP SISWA + BULAN
                        // ============================
                        foreach ($siswas as $siswa) {
                            foreach ($bulanList as $bulan) {

                                // 🔒 Periode (PASTI YYYY-MM)
                                $periode = $jenis->tipe === 'bulanan'
                                    ? "{$tahun}-{$bulan}"
                                    : null;

                                // 🔒 Cegah dobel tagihan bulanan
                                if ($periode) {
                                    $exists = Tagihan::where('siswa_id', $siswa->id)
                                        ->where('jenis_tagihan_id', $jenis->id)
                                        ->where('periode', $periode)
                                        ->exists();

                                    if ($exists) {
                                        continue;
                                    }
                                }

                                Tagihan::create([
                                    'lembaga_id'        => $siswa->lembaga_id,
                                    'tahun_ajaran_id'   => $tahunAjaran->id,
                                    'siswa_id'          => $siswa->id,
                                    'jenis_tagihan_id'  => $jenis->id,
                                    'jenis'             => $jenis->nama,
                                    'kode_tagihan'      => 'TAG-' . now()->format('YmdHis') . "-{$siswa->id}" . ($bulan ? "-{$bulan}" : ''),
                                    'tipe'              => $jenis->tipe,
                                    'total_cicilan'     => $jenis->tipe === 'angsuran'
                                        ? $jenis->total_cicilan
                                        : null,
                                    'tanggal_tagih'     => now(),
                                    'jumlah'            => $data['jumlah'],
                                    'dibayar'           => 0,
                                    'status'            => 'belum_bayar',
                                    'periode'           => $periode,
                                ]);

                                $count++;
                            }
                        }

                        DB::commit();

                        Notification::make()
                            ->title("Berhasil membuat {$count} tagihan {$jenis->nama}")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        DB::rollBack();

                        Notification::make()
                            ->title('Gagal generate tagihan')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                })

                ->modalHeading('Generate Tagihan Massal Berdasarkan Jenis & Kelas')
                ->modalSubmitActionLabel('Generate Sekarang')
                ->requiresConfirmation(),
        ];
    }
}
