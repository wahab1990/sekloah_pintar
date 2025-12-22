<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiswaPpdbResource\Pages;
use App\Models\SiswaPpdb;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Asrama;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use App\Services\FonnteService;
use Filament\Tables\Actions\Action;
use App\Models\JenisTagihan;
use App\Models\Tagihan;

class SiswaPpdbResource extends Resource
{
    protected static ?string $model = SiswaPpdb::class;
    protected static ?string $navigationGroup = 'PPDB';
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $label = 'Calon Siswa';
    protected static ?string $pluralLabel = 'PPDB Masuk';
    protected static ?string $navigationLabel = 'Calon Siswa';

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                $user = Auth::user();
                if ($user->isAdminLembaga()) {
                    $query->where('lembaga_id', $user->lembaga_id);
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('kode_pendaftaran')
                    ->label('Kode')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('wali.nama')
                    ->label('Wali'),

                Tables\Columns\TextColumn::make('kelas_tujuan')
                    ->label('Kelas'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'gray' => 'baru',
                        'warning' => 'proses_verifikasi',
                        'info' => 'tes',
                        'success' => 'lulus',
                        'danger' => 'gagal',
                        'primary' => 'daftar_ulang',
                        'secondary' => 'selesai',
                    ])
                    ->formatStateUsing(fn($state) => ucfirst(str_replace('_', ' ', $state))),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'proses_verifikasi' => 'Proses Verifikasi',
                        'tes' => 'Tes',
                        'lulus' => 'Lulus',
                        'gagal' => 'Gagal',
                        'daftar_ulang' => 'Daftar Ulang',
                        'selesai' => 'Selesai',
                    ])

            ])
            ->actions([
                Action::make('buat_formulir')
                    ->label('Buat Uang Formulir')
                    ->icon('heroicon-o-banknotes')
                    ->visible(fn($record) => $record->status === 'baru')
                    ->action(function ($record) {

                        $jenis = JenisTagihan::where('nama', 'Uang Formulir PPDB')->firstOrFail();

                        Tagihan::firstOrCreate(
                            [
                                // KUNCI DUPLIKASI
                                'siswa_ppdb_id'    => $record->id,
                                'jenis_tagihan_id' => $jenis->id,
                            ],
                            [
                                // RELASI
                                'lembaga_id'       => $record->lembaga_id,
                                'tahun_ajaran_id'  => $record->tahun_ajaran_id,

                                // IDENTITAS TAGIHAN
                                'kode_tagihan'     => 'PPDB-F-' . strtoupper(Str::random(6)),
                                'jenis'            => 'ppdb_formulir',
                                'tipe'             => $jenis->tipe,            // bulanan
                                'total_cicilan'    => 1,

                                // NILAI KEUANGAN
                                'jumlah'           => $jenis->nominal_default, // TOTAL TAGIHAN
                                'dibayar'          => 0,

                                // STATUS & PERIODE
                                'status'           => 'menunggu',
                                'periode'          => 'PPDB-' . now()->year,
                                'tanggal_tagih'    => now(),
                            ]
                        );
                    })
                    ->requiresConfirmation()
                    ->successNotificationTitle('Tagihan uang formulir berhasil dibuat'),

                Tables\Actions\Action::make('cetakKartu')
                    ->label('Cetak Kartu')
                    ->icon('heroicon-o-clipboard')
                    ->color('danger')
                    ->visible(fn($record) => in_array($record->status, ['tes', 'lulus', 'daftar_ulang', 'selesai']))
                    ->url(fn($record) => route('ppdb.kartu.cetak', $record->id))
                    ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make(),

                // 1️⃣ Verifikasi Berkas
                Tables\Actions\Action::make('verifikasi')
                    ->label('Verifikasi Berkas')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('warning')
                    ->visible(fn($record) => $record->status === 'baru')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'proses_verifikasi']);

                        self::whatsapp(
                            $record,
                            "📌 *Verifikasi Berkas PPDB*\n\n" .
                                "Berkas *{$record->nama_lengkap}* sedang diproses."
                        );

                        Notification::make()->title('Status: Proses Verifikasi')->success()->send();
                    }),

                // 2️⃣ Set Tes
                Tables\Actions\Action::make('prosesSeleksi')
                    ->label('Proses Seleksi')
                    ->icon('heroicon-o-adjustments-vertical')
                    ->color('info')
                    ->visible(fn($record) => $record->status === 'proses_verifikasi')
                    ->form([
                        Forms\Components\Radio::make('jenis')
                            ->label('Metode Seleksi')
                            ->options([
                                'tes'   => 'Tes Seleksi',
                                'lulus' => 'Lulus Tanpa Tes',
                            ])
                            ->reactive()
                            ->default('tes')
                            ->required(),

                        // ⏱ Jadwal Tanggal Tes
                        Forms\Components\DatePicker::make('tanggal_tes')
                            ->label('Tanggal Tes')
                            ->minDate(now())
                            ->reactive()
                            ->visible(fn($get) => $get('jenis') === 'tes')
                            ->required(fn($get) => $get('jenis') === 'tes')
                            ->helperText('Pilih tanggal pelaksanaan tes'),

                        // ⏰ Jam Tes
                        Forms\Components\TimePicker::make('waktu_tes')
                            ->label('Waktu Tes')
                            ->reactive()
                            ->visible(fn($get) => $get('jenis') === 'tes')
                            ->required(fn($get) => $get('jenis') === 'tes')
                            ->helperText('Pilih waktu tes dimulai'),
                    ])
                    ->requiresConfirmation()
                    ->action(function ($record, array $data) {

                        if ($data['jenis'] === 'tes') {
                            $record->update([
                                'status' => 'tes',
                                'tanggal_tes' => $data['tanggal_tes'],
                                'waktu_tes' => $data['waktu_tes'],
                            ]);

                            self::whatsapp(
                                $record,
                                "📌 *Jadwal Tes PPDB*\n\n" .
                                    "Ananda *{$record->nama_lengkap}* dijadwalkan:\n" .
                                    "📅 Tanggal: *{$data['tanggal_tes']}*\n" .
                                    "⏰ Waktu: *{$data['waktu_tes']} WIB*\n\n" .
                                    "Silakan hadir tepat waktu & pantau info di akun PPDB."
                            );

                            Notification::make()
                                ->title('Tes dijadwalkan!')
                                ->success()
                                ->send();
                        } else {

                            $record->update(['status' => 'lulus']);

                            self::whatsapp(
                                $record,
                                "🎉 *Selamat!*\n\n" .
                                    "Ananda *{$record->nama_lengkap}* dinyatakan *LULUS TANPA TES*.\n" .
                                    "Silakan lakukan *Daftar Ulang* segera di akun PPDB."
                            );

                            Notification::make()
                                ->title('Lulus tanpa tes!')
                                ->success()
                                ->send();
                        }
                    }),


                // 3️⃣ Lulus Tes
                Tables\Actions\Action::make('lulus')
                    ->label('Lulus')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status === 'tes')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'lulus']);

                        self::whatsapp(
                            $record,
                            "🎉 *Selamat!*\n\n" .
                                "Ananda *{$record->nama_lengkap}* dinyatakan *LULUS* PPDB.\n" .
                                "Silakan melakukan *Daftar Ulang*."
                        );

                        Notification::make()->title('Lulus Seleksi!')->success()->send();
                    }),

                // ❌ Gagal Tes
                Tables\Actions\Action::make('gagal')
                    ->label('Tidak Lulus')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn($record) => $record->status === 'tes')
                    ->form([
                        Forms\Components\Textarea::make('catatan_seleksi')
                            ->label('Catatan Seleksi')
                            ->required()
                    ])
                    ->requiresConfirmation()
                    ->action(function ($record, $data) {
                        $record->update([
                            'status' => 'gagal',
                            'catatan_seleksi' => $data['catatan_seleksi'],
                        ]);

                        self::whatsapp(
                            $record,
                            "Mohon maaf 🙏\n\n" .
                                "Ananda *{$record->nama_lengkap}* belum lulus seleksi.\n\n" .
                                "Catatan:\n{$data['catatan_seleksi']}"
                        );

                        Notification::make()->title('Status: Tidak Lulus')->danger()->send();
                    }),
                Action::make('buat_daftar_ulang')
                    ->label('Buat Daftar Ulang')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->visible(fn($record) => $record->status === 'daftar_ulang')
                    ->action(function ($record) {

                        $jenis = JenisTagihan::where('nama', 'Daftar Ulang PPDB')->firstOrFail();

                        Tagihan::firstOrCreate(
                            [
                                // KUNCI DUPLIKASI
                                'siswa_ppdb_id'    => $record->id,
                                'jenis_tagihan_id' => $jenis->id,
                            ],
                            [
                                // RELASI
                                'lembaga_id'       => $record->lembaga_id,
                                'tahun_ajaran_id'  => $record->tahun_ajaran_id,

                                // IDENTITAS TAGIHAN
                                'kode_tagihan'     => 'PPDB-DU-' . strtoupper(Str::random(6)),
                                'jenis'            => 'ppdb_daftar_ulang',
                                'tipe'             => $jenis->tipe,            // angsuran
                                'total_cicilan'    => $jenis->total_cicilan,

                                // NILAI KEUANGAN
                                'jumlah'           => $jenis->nominal_default, // TOTAL TAGIHAN
                                'dibayar'          => 0,

                                // STATUS & PERIODE
                                'status'           => 'menunggu',
                                'periode'          => 'PPDB-' . now()->year,
                                'tanggal_tagih'    => now(),
                            ]
                        );
                    })
                    ->requiresConfirmation()
                    ->successNotificationTitle('Tagihan daftar ulang berhasil dibuat'),
                // 4️⃣ Set Daftar Ulang
                Tables\Actions\Action::make('daftarUlang')
                    ->label('Set Daftar Ulang')
                    ->icon('heroicon-o-clipboard-document')
                    ->color('primary')
                    ->visible(fn($record) => $record->status === 'lulus')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'daftar_ulang']);

                        self::whatsapp(
                            $record,
                            "📌 *Daftar Ulang PPDB*\n\n" .
                                "Silakan lakukan daftar ulang di akun PPDB."
                        );

                        Notification::make()->title('Status: Daftar Ulang')->success()->send();
                    }),

                // 5️⃣ Finalisasi → Buat Akun Siswa
                Tables\Actions\Action::make('finalisasi')
                    ->label('Finalisasi • Jadikan Siswa')
                    ->icon('heroicon-o-academic-cap')
                    ->color('success')
                    ->visible(fn($record) => $record->status === 'daftar_ulang')
                    ->form(fn($record) => [
                        Forms\Components\Select::make('kelas_id')
                            ->label('Kelas')
                            ->options(Kelas::where('lembaga_id', $record->lembaga_id)->pluck('nama_kelas', 'id'))
                            ->required()
                            ->searchable(),

                        Forms\Components\Select::make('asrama_id')
                            ->label('Asrama')
                            ->options(Asrama::where('lembaga_id', $record->lembaga_id)->pluck('nama_asrama', 'id'))
                            ->required()
                            ->searchable(),
                    ])
                    ->requiresConfirmation()
                    ->action(function ($record, $data) {

                        // Format: YYYYMM + 4 digit increment
                        $prefix = date('Ym'); // contoh: 202503

                        $lastSiswa = \App\Models\Siswa::where('nis', 'like', $prefix . '%')
                            ->orderBy('nis', 'desc')
                            ->first();

                        $lastNumber = $lastSiswa ? intval(substr($lastSiswa->nis, -4)) : 0;
                        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

                        $nis = $prefix . $newNumber;

                        $pin = rand(100000, 999999);

                        Siswa::updateOrCreate(
                            ['nik' => $record->nik],
                            [
                                'nama' => $record->nama_lengkap,
                                'nik'  => $record->nik,
                                'jenis_kelamin' => $record->jenis_kelamin,
                                'lembaga_id' => $record->lembaga_id,
                                'kelas_id'   => $data['kelas_id'],
                                'asrama_id'  => $data['asrama_id'],
                                'alamat'     => $record->alamat,
                                'nis'        => $nis,
                                'pin'        => bcrypt($pin),
                                'status'     => 'aktif',
                            ]
                        );

                        $record->update(['status' => 'selesai']);

                        self::whatsapp(
                            $record,
                            "🎓 *Selamat Bergabung!*\n\n" .
                                "Ananda *{$record->nama_lengkap}* resmi menjadi siswa aktif.\n\n" .
                                "🆔 *NIS*: {$nis}\n🔑 *PIN*: {$pin}\n\n" .
                                "Simpan dan jangan sebarkan kepada orang lain."
                        );

                        Notification::make()->title('Finalisasi Berhasil!')->success()->send();
                    }),
            ])
        ;
    }
    private static function whatsapp($record, string $message): void
    {
        if (!$record->wali?->no_hp) return;

        try {
            $res = \App\Helpers\Fonnte::send($record->wali->no_hp, $message);

            \Log::info('[WA-SEND]', $res);
        } catch (\Throwable $e) {
            \Log::error('[WA-ERROR] ' . $e->getMessage());
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiswaPpdbs::route('/'),
            'view' => Pages\ViewSiswaPpdb::route('/{record}'),
        ];
    }
}
