<?php

namespace App\Filament\Resources\PembayaranResource\Pages;

use App\Filament\Resources\PembayaranResource;
use App\Models\Pembayaran;
use App\Models\PembayaranCicilan;
use App\Models\Tagihan;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Setting;
use App\Models\KasTransaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification as FilamentNotification;

class CreatePembayaran extends CreateRecord
{
    protected static string $resource = PembayaranResource::class;
protected function getFormSchema(): array
{
    return [

        // =========================
        // PILIH SISWA
        // =========================
        \Filament\Forms\Components\Select::make('siswa_id')
            ->label('Cari / Pilih Siswa')
            ->searchable()
            ->getSearchResultsUsing(fn (string $search) =>
                Siswa::query()
                    ->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->limit(20)
                    ->pluck('nama', 'id')
            )
            ->getOptionLabelUsing(fn ($value) =>
                Siswa::find($value)?->nama
            )
            ->required()
            ->reactive(),

        // =========================
        // PILIH TAGIHAN SISWA
        // =========================
        \Filament\Forms\Components\Select::make('tagihan_id')
            ->label('Tagihan Siswa')
            ->visible(fn ($get) => filled($get('siswa_id')))
            ->options(function ($get) {

                if (!$get('siswa_id')) {
                    return [];
                }

                return Tagihan::where('siswa_id', $get('siswa_id'))
                    ->whereIn('status', ['menunggu', 'cicilan', 'belum_bayar'])
                    ->orderByDesc('tanggal_tagih')
                    ->get()
                    ->mapWithKeys(function ($tagihan) {

                        $sisa = max(0, $tagihan->jumlah - $tagihan->dibayar);

                        $label = "{$tagihan->jenis}";

                        if ($tagihan->tipe === 'bulanan' && $tagihan->periode) {
                            $label .= " ({$tagihan->periode})";
                        }

                        $label .= " | Sisa: Rp " . number_format($sisa, 0, ',', '.');

                        return [$tagihan->id => $label];
                    });
            })
            ->required()
            ->reactive(),

        // =========================
        // INFO TAGIHAN (READ ONLY)
        // =========================
        \Filament\Forms\Components\Placeholder::make('info_tagihan')
            ->label('Informasi Tagihan')
            ->visible(fn ($get) => filled($get('tagihan_id')))
            ->content(function ($get) {

                $tagihan = Tagihan::find($get('tagihan_id'));
                if (!$tagihan) return '-';

                return
                    "Jenis: {$tagihan->jenis}\n" .
                    "Total: Rp " . number_format($tagihan->jumlah, 0, ',', '.') . "\n" .
                    "Dibayar: Rp " . number_format($tagihan->dibayar, 0, ',', '.') . "\n" .
                    "Sisa: Rp " . number_format(max(0, $tagihan->jumlah - $tagihan->dibayar), 0, ',', '.');
            }),

        // =========================
        // INPUT PEMBAYARAN
        // =========================
        \Filament\Forms\Components\TextInput::make('jumlah')
            ->label('Jumlah Bayar')
            ->numeric()
            ->required(),

        \Filament\Forms\Components\Select::make('metode')
            ->label('Metode Pembayaran')
            ->options([
                'tunai'   => 'Tunai',
                'transfer'=> 'Transfer',
                'saldo'   => 'Saldo Tabungan',
            ])
            ->default('tunai')
            ->required(),

        \Filament\Forms\Components\DateTimePicker::make('tanggal_bayar')
            ->label('Tanggal Bayar')
            ->default(now())
            ->required(),

        \Filament\Forms\Components\Textarea::make('keterangan')
            ->label('Keterangan')
            ->rows(2),
    ];
}

    /**
     * Proses pembuatan record pembayaran atau cicilan
     */
    protected function handleRecordCreation(array $data): Model
{
    return DB::transaction(function () use ($data) {

        // =========================
        // VALIDASI AWAL
        // =========================
        if (empty($data['tagihan_id']) || empty($data['jumlah'])) {
            $this->sendToast(
                'Data tidak lengkap',
                'Pastikan tagihan dan nominal pembayaran telah diisi.',
                'danger'
            );
            throw new \Exception('Data tidak lengkap');
        }

        $tagihan = Tagihan::with('siswa.lembaga.yayasan')
            ->lockForUpdate()
            ->find($data['tagihan_id']);

        if (!$tagihan || !$tagihan->siswa) {
            $this->sendToast(
                'Tagihan tidak ditemukan',
                'Pastikan data tagihan dan siswa valid.',
                'danger'
            );
            throw new \Exception('Tagihan tidak ditemukan');
        }

        $siswa        = $tagihan->siswa;
        $tanggalBayar = $data['tanggal_bayar'] ?? now();
        $jumlah       = (float) $data['jumlah'];
        $metode       = $data['metode'] ?? 'tunai';

        // =========================
        // VALIDASI SISA TAGIHAN
        // =========================
        $sisaTagihan = max(0, $tagihan->jumlah - $tagihan->dibayar);

        if ($jumlah <= 0) {
            throw new \Exception('Jumlah pembayaran tidak valid');
        }

        if ($jumlah > $sisaTagihan) {
            $this->sendToast(
                'Jumlah pembayaran terlalu besar',
                "Sisa tagihan hanya Rp " . number_format($sisaTagihan, 0, ',', '.'),
                'danger'
            );
            throw new \Exception('Jumlah melebihi sisa tagihan');
        }

        // =========================
        // VALIDASI TAGIHAN BULANAN
        // =========================
        if ($tagihan->tipe === 'bulanan' && $jumlah < $sisaTagihan) {
            $this->sendToast(
                'Pembayaran tidak valid',
                'Tagihan bulanan wajib dibayar lunas.',
                'danger'
            );
            throw new \Exception('Tagihan bulanan wajib lunas');
        }

        // =========================
        // VALIDASI SALDO (JIKA PAKAI SALDO)
        // =========================
        if ($metode === 'saldo') {
            if ($siswa->saldo_tabungan < $jumlah) {
                $this->sendToast(
                    'Saldo tidak mencukupi',
                    "Saldo siswa {$siswa->nama} hanya Rp " . number_format($siswa->saldo_tabungan, 0, ',', '.'),
                    'danger'
                );
                throw new \Exception('Saldo siswa tidak cukup');
            }

            $siswa->decrement('saldo_tabungan', $jumlah);
        }

        // =========================
        // SIMPAN PEMBAYARAN (SATU TABEL)
        // =========================
        $pembayaran = Pembayaran::create([
            'tagihan_id'    => $tagihan->id,
            'user_id'       => auth()->id(),
            'tanggal_bayar' => $tanggalBayar,
            'metode'        => $metode,
            'jumlah'        => $jumlah,
            'bukti'         => $data['bukti'] ?? null,
            'status'        => 'berhasil',
        ]);

        // =========================
        // LOGIC KAS TRANSAKSI
        // =========================
        try {
            $kasExists = KasTransaksi::where('sumber', 'Pembayaran')
                ->where('referensi_id', $pembayaran->id)
                ->exists();

            if (!$kasExists) {
                KasTransaksi::create([
                    'yayasan_id'   => $tagihan->lembaga->yayasan_id ?? 1,
                    'lembaga_id'   => $tagihan->lembaga->id,
                    'tanggal'      => $tanggalBayar,
                    'tipe'         => 'masuk',
                    'kategori'     => 'Pembayaran Tagihan',
                    'sumber'       => 'Pembayaran',
                    'referensi_id' => $pembayaran->id,
                    'deskripsi'    => "Pembayaran {$tagihan->jenis} - {$siswa->nama}",
                    'nominal'      => $jumlah,
                    'metode'       => $metode,
                    'status'       => 'disetujui',
                    'dibuat_oleh'  => auth()->id(),
            ]);
            }
        } catch (\Throwable $e) {
            Log::error('Gagal simpan KasTransaksi', [
                'error' => $e->getMessage(),
                'pembayaran_id' => $pembayaran->id,
            ]);
        }

        // =========================
        // UPDATE TAGIHAN
        // =========================
        $tagihan->dibayar += $jumlah;

        if ($tagihan->dibayar >= $tagihan->jumlah) {
            $tagihan->status = 'lunas';
        } else {
            $tagihan->status = 'cicilan';
        }

        $tagihan->save();

        // =========================
        // NOTIFIKASI
        // =========================
        $this->sendToast(
            'Pembayaran Disimpan',
            "Pembayaran Rp " . number_format($jumlah, 0, ',', '.') . " berhasil disimpan.",
            'success'
        );

        $this->sendWaNotif($siswa, $tagihan, $jumlah, 'pembayaran');

        return $pembayaran;
    });
}

    /**
     * 📱 Kirim WhatsApp ke orang tua menggunakan Fonnte
     */
    private function sendWaNotif(Siswa $siswa, Tagihan $tagihan, float $jumlah, string $tipe): void
    {
        if (empty($siswa->orangtua_phone)) return;

        $setting = Setting::getSettings();
        if (!$setting || !$setting->fonnte_aktif || !$setting->fonnte_token) return;

        $template = $tipe === 'angsuran'
            ? ($setting->fonnte_template_tagihan ??
                "Halo *{nama_orangtua}*,\n\nangsuran untuk *{jenis_tagihan}* atas nama *{nama_siswa}* sebesar *Rp {jumlah}* telah dibayarkan.")
            : ($setting->fonnte_template_pembayaran ??
                "Halo *{nama_orangtua}*,\n\nPembayaran tagihan *{jenis_tagihan}* atas nama *{nama_siswa}* sebesar *Rp {jumlah}* telah diterima.\n\nTerima kasih 🙏");

        $message = str_replace(
            ['{nama_orangtua}', '{nama_siswa}', '{jenis_tagihan}', '{jumlah}'],
            [$siswa->orangtua_nama, $siswa->nama, $tagihan->jenis, number_format($jumlah, 0, ',', '.')],
            $template
        );

        // Normalisasi nomor
        $phone = preg_replace('/[^0-9]/', '', $siswa->orangtua_phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        try {
            \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => $setting->fonnte_token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $phone,
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Fonnte Error: ' . $e->getMessage());
        }
    }

    /**
     * 🔔 Notifikasi Toast instan (Filament)
     */
    private function sendToast(string $title, string $message, string $type = 'info'): void
    {
        FilamentNotification::make()
            ->title($title)
            ->body($message)
            ->{$type}()
            ->send();
    }

    /**
     * 🔔 Notifikasi ke Lonceng Filament (database)
     */
    private function sendToLonceng(string $title, string $message, string $type = 'info'): void
    {
        FilamentNotification::make()
            ->title($title)
            ->body($message)
            ->{$type}()
            ->sendToDatabase(User::all());
    }

    protected function getCreatedNotification(): ?FilamentNotification
    {
        return null; // disable notifikasi default
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
