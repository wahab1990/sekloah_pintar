<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IzinKeluarSiswaResource\Pages;
use App\Models\IzinKeluarSiswa;
use App\Models\IzinLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Helpers\Fonnte;
use Carbon\Carbon;

class IzinKeluarSiswaResource extends Resource
{
    protected static ?string $model = IzinKeluarSiswa::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Perizinan Siswa';
    protected static ?int $navigationSort = 21;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga')
                ->relationship('lembaga', 'nama')
                ->required()
                ->reactive() // <- WAJIB agar perubahan trigger di field lain
                ->visible(fn() => auth()->user()?->isYayasan())
                ->disabled(fn() => auth()->user()?->isAdminLembaga())
                ->default(fn() => auth()->user()?->lembaga_id),

            Forms\Components\Select::make('siswa_id')
                ->label('Siswa')
                ->options(function (callable $get) {
                    $lembagaId = $get('lembaga_id') ?? auth()->user()?->lembaga_id;
                    if (!$lembagaId) return [];
                    return \App\Models\Siswa::where('lembaga_id', $lembagaId)
                        ->orderBy('nama')
                        ->pluck('nama', 'id');
                })
                ->searchable()
                ->required()
                ->helperText('Pilih siswa yang akan izin keluar.')
                ->reactive(), // Biar update jika lembaga diganti

            Forms\Components\Textarea::make('alasan')
                ->required()
                ->label('Alasan Izin')
                ->rows(2)
                ->placeholder('Contoh: Ada keperluan keluarga, periksa ke dokter, dll.'),

            Forms\Components\TextInput::make('wali_penjemput')
                ->label('Nama Penjemput')
                ->required()
                ->placeholder('Nama lengkap penjemput'),

            Forms\Components\TextInput::make('hubungan_penjemput')
                ->label('Hubungan dengan Siswa')
                ->required()
                ->placeholder('Contoh: Ayah, Ibu, Paman, Kakak, dll.'),

            Forms\Components\TextInput::make('no_hp_penjemput')
                ->label('No HP Penjemput')
                ->required()
                ->helperText('Pastikan nomor aktif WhatsApp!')
                ->mask('9999-9999-9999')
                ->maxLength(15),

            Forms\Components\DateTimePicker::make('waktu_keluar')
                ->required()
                ->label('Waktu Keluar')
                ->helperText('Isi waktu siswa keluar pondok/sekolah.'),

            Forms\Components\DateTimePicker::make('waktu_kembali')
                ->label('Waktu Kembali')
                ->helperText('Isi waktu siswa kembali (jika sudah kembali).'),

            Forms\Components\Select::make('status')
                ->options([
                    'menunggu'  => 'Menunggu Persetujuan',
                    'disetujui' => 'Disetujui',
                    'ditolak'   => 'Ditolak',
                    'keluar'    => 'Sedang Keluar',
                    'kembali'   => 'Sudah Kembali',
                ])
                ->default('menunggu')
                ->label('Status Izin')
                ->required(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn($state) => strtoupper($state)),

                Tables\Columns\TextColumn::make('alasan')
                    ->label('Alasan')
                    ->limit(40)
                    ->tooltip(fn($record) => $record->alasan),

                Tables\Columns\TextColumn::make('waktu_keluar')
                    ->label('Keluar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('waktu_kembali')
                    ->label('Kembali (Rencana)')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('waktu_kembali_real')
                    ->label('Kembali (Real)')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->placeholder('-'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status Izin')
                    ->colors([
                        'warning' => 'menunggu',
                        'success' => ['disetujui', 'kembali'],
                        'danger' => 'ditolak',
                        'info' => 'keluar',
                    ])
                    ->formatStateUsing(fn($state) => ucfirst($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('lama_hari')
                    ->label('Lama')
                    ->sortable()
                    ->suffix(' hari')
                    ->placeholder('-'),

                Tables\Columns\BadgeColumn::make('terlambat')
                    ->label('Terlambat?')
                    ->colors([
                        'danger' => 1,   // Merah jika terlambat
                        'success' => 0,  // Hijau jika tepat waktu
                    ])
                    ->icons([
                        'heroicon-o-x-circle' => 1,
                        'heroicon-o-check-circle' => 0,
                    ])
                    ->formatStateUsing(function ($state, $record) {
                        if (!$record->waktu_kembali || !$record->waktu_kembali_real) return '-';
                        return $state ? 'Ya' : 'Tidak';
                    })
                    ->tooltip(function ($record) {
                        if (!$record->terlambat) return "Kembali tepat waktu";
                        return "Keterlambatan: " .
                            \Carbon\Carbon::parse($record->waktu_kembali_real)
                            ->diffForHumans(\Carbon\Carbon::parse($record->waktu_kembali), true);
                    }),
            ])


            ->actions([

                // ✅ SETUJUI
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn($record) => $record->status === 'menunggu')
                    ->form([
                        Forms\Components\DateTimePicker::make('waktu_kembali')
                            ->label('Tentukan Waktu Kembali')
                            ->required()
                            ->minDate(Carbon::parse($record->waktu_keluar ?? now())),

                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan (Opsional)')
                            ->placeholder('Contoh: Harap kembali sebelum jam 17.00')
                            ->nullable(),
                    ])
                    ->action(function ($record, $data) {

                        $tanggalKeluar = Carbon::parse($record->waktu_keluar);
                        $tanggalKembali = Carbon::parse($data['waktu_kembali']);

                        // Hitung lama izin
                        $lamaHari = $tanggalKeluar->diffInDays($tanggalKembali) ?: 1;

                        $record->update([
                            'status' => 'disetujui',
                            'waktu_kembali' => $tanggalKembali,
                            'lama_hari' => $lamaHari,
                            'catatan' => $data['catatan'] ?? null,
                        ]);

                        IzinLog::create([
                            'izin_id' => $record->id,
                            'event' => 'disetujui',
                            'note' => $data['catatan'] ?? null,
                        ]);

                        $waliHp = $record->siswa->wali->no_hp ?? $record->siswa->no_hp;

                        Fonnte::send(
                            $waliHp,
                            "✅ *Izin Disetujui*\n\n" .
                                "👤 Santri : *{$record->siswa->nama}*\n" .
                                "🚪 Keluar : {$tanggalKeluar->translatedFormat('d F Y H:i')}\n" .
                                "🏡 Kembali : {$tanggalKembali->translatedFormat('d F Y H:i')}\n\n" .
                                ($data['catatan'] ? "📝 Catatan: {$data['catatan']}\n\n" : "") .
                                "Mohon kembali tepat waktu. 🌿"
                        );
                    }),

                // ❌ TOLAK
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(fn($record) => $record->status === 'menunggu')
                    ->form([
                        Forms\Components\Textarea::make('catatan')->required()->label('Alasan Penolakan'),
                    ])
                    ->action(function ($record, $data) {

                        $record->update(['status' => 'ditolak', 'catatan' => $data['catatan']]);
                        IzinLog::create(['izin_id' => $record->id, 'event' => 'ditolak', 'note' => $data['catatan']]);

                        Fonnte::send(
                            $record->siswa->wali->no_hp ?? $record->siswa->no_hp,
                            "❌ *Izin Ditolak*\n\nAlasan: {$data['catatan']}"
                        );
                    }),

                // 🚪 KONFIRMASI KELUAR
                Tables\Actions\Action::make('mark_keluar')
                    ->label('Konfirmasi Keluar')
                    ->color('info')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->visible(fn($record) => $record->status === 'disetujui')
                    ->action(function ($record) {

                        $record->update(['status' => 'keluar']);
                        IzinLog::create(['izin_id' => $record->id, 'event' => 'keluar']);
                    }),

                // 🏡 KONFIRMASI KEMBALI — HITUNG LAMA + TERLAMBAT
                Tables\Actions\Action::make('mark_kembali')
                    ->label('Konfirmasi Kembali')
                    ->color('success')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn($record) => in_array($record->status, ['disetujui', 'keluar']))
                    ->action(function ($record) {

                        $target = Carbon::parse($record->waktu_kembali); // waktu seharusnya kembali
                        $real   = now(); // waktu benar-benar kembali

                        // hitung lama izin dari keluar sampai real kembali
                        $lama = Carbon::parse($record->waktu_keluar)->diffInDays($real) ?: 1;

                        // tentukan apakah telat
                        $terlambat = $real->greaterThan($target) ? 1 : 0;

                        $record->update([
                            'status' => 'kembali',
                            'waktu_kembali_real' => $real,
                            'lama_hari' => $lama,
                            'terlambat' => $terlambat,
                        ]);

                        IzinLog::create(['izin_id' => $record->id, 'event' => 'kembali']);

                        $hp = $record->siswa->wali->no_hp ?? $record->siswa->no_hp;

                        if ($terlambat) {
                            Fonnte::send(
                                $hp,
                                "⏱ *Santri Terlambat Kembali*\n\n" .
                                    "{$record->siswa->nama} kembali *melebihi waktu yang ditentukan*.\n" .
                                    "Keterlambatan: *{$real->diffForHumans($target, true)}*.\n" .
                                    "Mohon perhatian untuk izin selanjutnya."
                            );
                        } else {
                            Fonnte::send(
                                $hp,
                                "🏡 *Santri Telah Kembali Tepat Waktu*\n\n" .
                                    "{$record->siswa->nama} kembali sesuai jadwal.\nAlhamdulillah 🌿"
                            );
                        }
                    }),


            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIzinKeluarSiswas::route('/'),
            'create' => Pages\CreateIzinKeluarSiswa::route('/create'), // ✅ Admin bisa buat izin manual
        ];
    }
}
