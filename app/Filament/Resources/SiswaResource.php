<?php

namespace App\Filament\Resources;

use App\Models\Siswa;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\FileUpload;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;
use Filament\Tables\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SiswaExport;
use App\Imports\SiswaImport;
use Filament\Forms\Components\Actions;
use App\Exports\SiswaTemplateExport;
use Filament\Notifications\Notification;

class SiswaResource extends Resource
{
    protected static ?string $model = Siswa::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Siswa';
    protected static ?int $navigationSort = 4;

    // 🔐 Role filter
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isYayasan() || $user->isAdminLembaga());
    }

    // 🧩 Form
    public static function form(Form $form): Form
    {
        return $form->schema([

            // =============================
            // 1) Identitas Utama
            // =============================
            Forms\Components\Section::make('Identitas Siswa')
                ->schema([
                    Forms\Components\Select::make('lembaga_id')
                        ->relationship('lembaga', 'nama')
                        ->label('Lembaga')
                        ->visible(fn() => auth()->user()->isYayasan())
                        ->required(),

                    Forms\Components\Select::make('kelas_id')
                        ->relationship('kelas', 'nama_kelas')
                        ->label('Kelas')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('rfid_code')
                        ->label('RFID / Kode Kartu')
                        ->helperText('Scan / Tap kartu RFID di mesin pembaca')
                        ->placeholder('Contoh: 8901234567')
                        ->maxLength(50)
                        ->unique(ignoreRecord: true)
                        ->suffixIcon('heroicon-o-credit-card')
                        ->extraAttributes(['autocomplete' => 'off']),

                    Forms\Components\TextInput::make('nis')
                        ->label('NIS')
                        ->unique(ignoreRecord: true)
                        ->maxLength(20),

                    Forms\Components\TextInput::make('nisn')
                        ->label('NISN')
                        ->unique(ignoreRecord: true)
                        ->maxLength(20)
                        ->required(),

                    Forms\Components\TextInput::make('nik')
                        ->label('NIK')
                        ->maxLength(25),

                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(150),

                    // Forms\Components\Select::make('jenjang')
                    //     ->label('Jenjang')
                    //     ->options([
                    //         'SD' => 'SD',
                    //         'SMP' => 'SMP',
                    //         'SMA' => 'SMA',
                    //         'MADIN' => 'MADIN',
                    //     ])
                    //     ->required(),

                    Forms\Components\Select::make('jenis_kelamin')
                        ->label('Jenis Kelamin')
                        ->options([
                            'L' => 'Laki-Laki',
                            'P' => 'Perempuan',
                        ])
                        ->required(),
                ])
                ->columns(3),

            // =============================
            // 2) Data Kelahiran
            // =============================
            Forms\Components\Section::make('Data Kelahiran')
                ->schema([
                    Forms\Components\TextInput::make('tempat_lahir')->label('Tempat Lahir'),
                    Forms\Components\DatePicker::make('tanggal_lahir')->label('Tanggal Lahir'),
                    Forms\Components\Select::make('golongan_darah')
                        ->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O'])
                        ->label('Golongan Darah'),
                ])
                ->columns(3),

            // =============================
            // 3) Data Fisik
            // =============================
            Forms\Components\Section::make('Data Fisik')
                ->schema([
                    Forms\Components\TextInput::make('tinggi_badan')->numeric()->label('Tinggi Badan (cm)'),
                    Forms\Components\TextInput::make('berat_badan')->numeric()->label('Berat Badan (kg)'),
                ])
                ->columns(2),

            // =============================
            // 4) Alamat
            // =============================
            Forms\Components\Section::make('Alamat Lengkap')
                ->schema([
                    Forms\Components\TextInput::make('alamat')
                        ->label('Alamat (Nama Jalan / RT / RW)')
                        ->placeholder('Contoh: Jl. Pendidikan No. 10, RT 03 / RW 05')
                        ->columnSpanFull(),

                    // PROVINSI
                    Forms\Components\Select::make('provinsi')
                        ->label('Provinsi')
                        ->options(Province::orderBy('name')->pluck('name', 'id'))
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(fn($set) => $set('kabupaten', null))
                        ->required(),

                    Forms\Components\Select::make('kabupaten')
                        ->label('Kabupaten / Kota')
                        ->options(
                            fn(callable $get) =>
                            $get('provinsi')
                                ? optional(Province::with('cities')->find($get('provinsi')))
                                ->cities->pluck('name', 'id')
                                : []
                        )
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(fn($set) => $set('kecamatan', null))
                        ->required(),

                    Forms\Components\Select::make('kecamatan')
                        ->label('Kecamatan')
                        ->options(
                            fn(callable $get) =>
                            $get('kabupaten')
                                ? optional(City::with('districts')->find($get('kabupaten')))
                                ->districts->pluck('name', 'id')
                                : []
                        )
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(fn($set) => $set('desa', null))
                        ->required(),

                    Forms\Components\Select::make('desa')
                        ->label('Desa / Kelurahan')
                        ->options(
                            fn(callable $get) =>
                            $get('kecamatan')
                                ? optional(District::with('villages')->find($get('kecamatan')))
                                ->villages->pluck('name', 'id')
                                : []
                        )
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $village = Village::find($state);
                            $set('kode_pos', $village?->meta['pos'] ?? null);
                        })
                        ->required(),

                    Forms\Components\TextInput::make('kode_pos')
                        ->label('Kode Pos')
                        ->readonly()
                        ->dehydrated(),

                ])
                ->columns(2),

Forms\Components\Section::make('Data Orang Tua')
    ->schema([
        Forms\Components\TextInput::make('no_kk')
            ->label('No KK')
            ->columnSpanFull(),

        // ===== Kolom Ayah (kiri) =====
        Forms\Components\Group::make()
            ->schema([
                Forms\Components\TextInput::make('nik_ayah')->label('NIK Ayah'),
                Forms\Components\TextInput::make('nama_ayah')->label('Nama Ayah'),
                Forms\Components\Select::make('status_ayah')
                    ->label('Status Ayah')
                    ->options(['hidup' => 'Hidup', 'meninggal' => 'Meninggal'])
                    ->default('hidup'),
                Forms\Components\TextInput::make('pekerjaan_ayah')->label('Pekerjaan Ayah'),
                Forms\Components\TextInput::make('pendidikan_ayah')->label('Pendidikan Ayah'),
                Forms\Components\TextInput::make('penghasilan_ayah')->label('Penghasilan Ayah'),
                Forms\Components\TextInput::make('no_hp_ayah')->label('No HP/WA Ayah'),
            ]),

        // ===== Kolom Ibu (kanan) =====
        Forms\Components\Group::make()
            ->schema([
                Forms\Components\TextInput::make('nik_ibu')->label('NIK Ibu'),
                Forms\Components\TextInput::make('nama_ibu')->label('Nama Ibu'),
                Forms\Components\Select::make('status_ibu')
                    ->label('Status Ibu')
                    ->options(['hidup' => 'Hidup', 'meninggal' => 'Meninggal'])
                    ->default('hidup'),
                Forms\Components\TextInput::make('pekerjaan_ibu')->label('Pekerjaan Ibu'),
                Forms\Components\TextInput::make('pendidikan_ibu')->label('Pendidikan Ibu'),
                Forms\Components\TextInput::make('penghasilan_ibu')->label('Penghasilan Ibu'),
                Forms\Components\TextInput::make('no_hp_ibu')->label('No HP/WA Ibu'),
            ]),
    ])
    ->columns(2),


            Forms\Components\Section::make('Asrama & Wali Santri')
                ->schema([
                    Forms\Components\Select::make('asrama_id')
                        ->relationship('asrama', 'nama_asrama')
                        ->searchable()
                        ->preload()
                        ->label('Asrama'),

                    Forms\Components\Select::make('wali_id')
                        ->relationship('wali', 'nama')
                        ->searchable()
                        ->preload()
                        ->label('Wali Santri'),
                ])
                ->columns(2),

            // =============================
            // 7) Dokumen
            // =============================
            Forms\Components\Section::make('Dokumen & Foto')
                ->schema([

                    Forms\Components\FileUpload::make('foto')
                        ->label('Foto Siswa')
                        ->image()
                        ->imageEditor()
                        ->preserveFilenames()
                        ->directory('siswa')
                        ->maxSize(2048)
                        ->previewable(true)
                        ->enableDownload()
                        ->enableOpen(),

                    Forms\Components\FileUpload::make('scan_kk')
                        ->label('Scan KK')
                        ->directory('dokumen/siswa')
                        ->preserveFilenames()
                        ->previewable(true)
                        ->enableDownload()
                        ->enableOpen(),

                    Forms\Components\FileUpload::make('scan_akta')
                        ->label('Scan Akta')
                        ->directory('dokumen/siswa')
                        ->preserveFilenames()
                        ->previewable(true)
                        ->enableDownload()
                        ->enableOpen(),

                    Forms\Components\FileUpload::make('scan_ijazah')
                        ->label('Scan Ijazah')
                        ->directory('dokumen/siswa')
                        ->preserveFilenames()
                        ->previewable(true)
                        ->enableDownload()
                        ->enableOpen(),

                    Forms\Components\FileUpload::make('scan_kip')
                        ->label('Scan KIP')
                        ->directory('dokumen/siswa')
                        ->preserveFilenames()
                        ->previewable(true)
                        ->enableDownload()
                        ->enableOpen(),

                    Forms\Components\FileUpload::make('scan_kis')
                        ->label('Scan KIS')
                        ->directory('dokumen/siswa')
                        ->preserveFilenames()
                        ->previewable(true)
                        ->enableDownload()
                        ->enableOpen(),

                ])
                ->columns(3),

            // =============================
            // 8) Status & Lainnya
            // =============================
            Forms\Components\Section::make('Status & Lainnya')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options([
                            'aktif' => 'Aktif',
                            'lulus' => 'Lulus',
                            'keluar' => 'Keluar',
                            'cuti' => 'Cuti',
                        ])
                        ->default('aktif')
                        ->label('Status'),

                    Forms\Components\TextInput::make('tahun_masuk')->label('Tahun Masuk')->maxLength(4),

                    Forms\Components\TextInput::make('saldo_tabungan')
                        ->label('Saldo Tabungan (Rp)')
                        ->numeric()
                        ->default(0)
                        ->disabled(),

                    Forms\Components\Textarea::make('catatan_kesehatan')->label('Catatan Kesehatan'),

                    Forms\Components\TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn($state) => Hash::make($state))
                        ->dehydrated(fn($state) => filled($state)) // <-- Skip update jika kosong
                        ->required(fn($record) => !$record) // wajib saat create, tidak saat edit
                        ->helperText('Kosongkan jika tidak ingin mengubah password'),

                    Forms\Components\TextInput::make('pin')
                        ->label('PIN (6 digit)')
                        ->password()
                        ->revealable()
                        ->numeric()
                        ->rules(['digits:6'])
                        ->helperText('Kosongkan jika tidak ingin mengubah PIN')
                        ->dehydrated(fn($state) => filled($state)) // hanya simpan jika diisi
                        ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                        ->required(fn(string $context): bool => $context === 'create') // wajib saat create
                        ->visibleOn(['create', 'edit'])
                        ->afterStateHydrated(fn($component, $state) => $component->state('')), // <-- bikin kosong saat edit

                ])
                ->columns(2),
        ]);
    }

    // 📋 Tabel
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->size(45)
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('nis')
                    ->label('NIS')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nisn')
                    ->label('NISN')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('lembaga.nama')
                    ->label('Unit')
                    ->visible(fn() => auth()->user()->isYayasan())
                    ->color(function ($record) {
                        if (!$record->lembaga) return 'gray';
                        return match (strtolower($record->lembaga->jenis)) {
                            'sd' => 'info',
                            'smp' => 'warning',
                            'sma' => 'primary',
                            'tahfidz', 'madin' => 'success',
                            default => 'gray',
                        };
                    })
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('asrama.nama_asrama')
                    ->label('Asrama')
                    ->placeholder('-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('no_hp')
                    ->label('WA Ortu')
                    ->formatStateUsing(fn($state) => $state ? '+62' . ltrim($state, '0') : '-')
                    ->copyable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'aktif',
                        'warning' => 'cuti',
                        'danger' => fn($state) => in_array($state, ['keluar', 'pindah']),
                        'primary' => 'lulus',
                    ])
                    ->sortable()
                    ->searchable(),
            ])

            ->filters([
                SelectFilter::make('lembaga_id')
                    ->label('Filter Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn() => auth()->user()->isYayasan()),

                SelectFilter::make('kelas_id')
                    ->label('Filter Kelas')
                    ->relationship('kelas', 'nama_kelas'),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Siswa')
                    ->options([
                        'aktif' => 'Aktif',
                        'naik' => 'Naik',
                        'lulus' => 'Lulus',
                        'pindah' => 'Pindah',
                        'keluar' => 'Keluar',
                    ]),

            ])
            ->defaultSort('nama', 'asc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Siswa')
                    ->color('primary')
                    ->icon('heroicon-o-plus-circle'),
                Tables\Actions\Action::make('cetak_id_card_massal')
                    ->label('Cetak ID Card Massal')
                    ->icon('heroicon-o-identification')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('kelas_id')
                            ->label('Pilih Kelas')
                            ->options(\App\Models\Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                            ->searchable()
                            ->required()
                            ->placeholder('Pilih kelas...'),
                    ])
                    ->modalHeading('Cetak ID Card Berdasarkan Kelas')
                    ->modalSubmitActionLabel('Cetak Sekarang')
                    ->action(function (array $data) {
                        return redirect()->route('siswa.idcard.massal.kelas', $data['kelas_id']);
                    })
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('export')
                    ->label('Export Excel')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn() => Excel::download(new \App\Exports\SiswaExport, 'data-siswa.xlsx')),

                Tables\Actions\Action::make('import')
                    ->label('Import Excel')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->form([
                        // ✅ Tombol Download Template
                        Actions::make([
                            Actions\Action::make('downloadTemplate')
                                ->label('Download Template Excel')
                                ->icon('heroicon-o-document-arrow-down')
                                ->color('success')
                                ->action(function () {
                                    return Excel::download(new SiswaTemplateExport, 'template-siswa.xlsx');
                                }),
                        ])->columnSpanFull(),

                        // 📎 Upload File
                        FileUpload::make('file')
                            ->label('File Excel')
                            ->required()
                            ->acceptedFileTypes([
                                '.xlsx',
                                '.csv',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-excel',
                                'text/csv',
                            ]) // ✅ letakkan DI SINI
                            ->storeFiles(false), // tidak disimpan Permanen
                    ])
                    ->action(function (array $data) {
                        Excel::import(new SiswaImport, $data['file']->getRealPath()); // ✅ fix import
                        Notification::make()
                            ->title('✅ Import berhasil')
                            ->success()
                            ->send();
                    })

            ])

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn() => auth()->user()->isYayasan() || auth()->user()->isAdminLembaga()),
                Tables\Actions\Action::make('cetak_id_card')
                    ->label('Cetak ID')
                    ->icon('heroicon-o-identification')
                    ->color('primary')
                    ->url(fn($record) => route('siswa.idcard', ['siswa' => $record->id]))
                    ->openUrlInNewTab(),
                // Tables\Actions\Action::make('cetakRapor')
                //     ->label('Cetak Rapor')
                //     ->icon('heroicon-o-printer')
                //     ->color('success')
                //     ->url(fn($record) => route('rapor.cetak', $record->id))
                //     ->openUrlInNewTab()
                //     ->tooltip('Cetak rapor siswa ini'),

            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn() => auth()->user()->isYayasan()),

                // ==== Bulk Action Naik Kelas ====
                Tables\Actions\BulkAction::make('naik_kelas')
                    ->label('Naik Kelas')
                    ->icon('heroicon-o-arrow-up')
                    ->color('primary')
                    ->form([
                        Forms\Components\Select::make('kelas_baru')
                            ->label('Kelas Tujuan')
                            ->options(\App\Models\Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                            ->required()
                            ->searchable(),
                    ])
                    ->action(function ($records, $data) {
                        foreach ($records as $siswa) {
                            \App\Models\MutasiSiswa::create([
                                'siswa_id' => $siswa->id,
                                'dari_kelas_id' => $siswa->kelas_id,
                                'ke_kelas_id' => $data['kelas_baru'],
                                'dari_lembaga_id' => $siswa->lembaga_id,
                                'ke_lembaga_id' => $siswa->lembaga_id,
                                'jenis_mutasi' => 'naik',
                                'tanggal_mutasi' => now(),
                                'catatan' => 'Naik kelas otomatis',
                            ]);
                            $siswa->update(['kelas_id' => $data['kelas_baru']]);
                        }
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Berhasil Naik Kelas')
                            ->body('Data siswa berhasil dinaikkan ke kelas baru.')
                            ->send();
                    })
                    ->requiresConfirmation(),

                // ==== Bulk Action Lulus ====
                Tables\Actions\BulkAction::make('luluskan')
                    ->label('Luluskan')
                    ->icon('heroicon-o-academic-cap')
                    ->color('success')
                    ->form([
                        Forms\Components\DatePicker::make('tanggal_lulus')
                            ->label('Tanggal Lulus')
                            ->default(now())
                            ->required(),
                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan')
                            ->placeholder('Keterangan opsional'),
                    ])
                    ->action(function ($records, $data) {
                        foreach ($records as $siswa) {
                            \App\Models\MutasiSiswa::create([
                                'siswa_id' => $siswa->id,
                                'dari_kelas_id' => $siswa->kelas_id,
                                'dari_lembaga_id' => $siswa->lembaga_id,
                                'jenis_mutasi' => 'lulus',
                                'tanggal_mutasi' => $data['tanggal_lulus'],
                                'catatan' => $data['catatan'] ?? null,
                            ]);
                            $siswa->update(['status' => 'lulus']);
                        }
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Siswa Diluluskan')
                            ->body('Status siswa berhasil diubah menjadi lulus.')
                            ->send();
                    })
                    ->requiresConfirmation(),

                // ==== Bulk Action Pindah ====
                Tables\Actions\BulkAction::make('pindahkan')
                    ->label('Pindahkan')
                    ->icon('heroicon-o-arrow-right')
                    ->color('danger')
                    ->form([
                        Forms\Components\Select::make('lembaga_tujuan')
                            ->label('Lembaga Tujuan')
                            ->options(\App\Models\Lembaga::orderBy('nama')->pluck('nama', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('kelas_tujuan')
                            ->label('Kelas Tujuan')
                            ->options(\App\Models\Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_pindah')
                            ->label('Tanggal Pindah')
                            ->default(now())
                            ->required(),
                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan')
                            ->placeholder('Keterangan opsional'),
                    ])
                    ->action(function ($records, $data) {
                        foreach ($records as $siswa) {
                            \App\Models\MutasiSiswa::create([
                                'siswa_id' => $siswa->id,
                                'dari_kelas_id' => $siswa->kelas_id,
                                'ke_kelas_id' => $data['kelas_tujuan'],
                                'dari_lembaga_id' => $siswa->lembaga_id,
                                'ke_lembaga_id' => $data['lembaga_tujuan'],
                                'jenis_mutasi' => 'pindah',
                                'tanggal_mutasi' => $data['tanggal_pindah'],
                                'catatan' => $data['catatan'] ?? null,
                            ]);
                            $siswa->update([
                                'lembaga_id' => $data['lembaga_tujuan'],
                                'kelas_id' => $data['kelas_tujuan'],
                                'status' => 'pindah',
                            ]);
                        }
                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Siswa Dipindah')
                            ->body('Siswa berhasil dipindahkan ke lembaga/kelas baru.')
                            ->send();
                    })
                    ->requiresConfirmation(),
            ]);
    }

    // 🧭 Halaman
    public static function getPages(): array
    {
        return [
            'index'  => SiswaResource\Pages\ListSiswas::route('/'),
            'create' => SiswaResource\Pages\CreateSiswa::route('/create'),
            'edit'   => SiswaResource\Pages\EditSiswa::route('/{record}/edit'),
        ];
    }

    // 🧠 Auto isi lembaga_id untuk admin lembaga
    protected static function booted()
    {
        static::creating(function ($record) {
            $user = auth()->user();
            if ($user && $user->isAdminLembaga() && empty($record->lembaga_id)) {
                $record->lembaga_id = $user->lembaga_id;
            }
        });
    }
}
