<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TagihanResource\Pages;
use App\Models\Tagihan;
use App\Models\Siswa;
use App\Models\JenisTagihan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use App\Models\TahunAjaran;
use Filament\Forms\Components\Select;
use Illuminate\Support\Carbon;

class TagihanResource extends Resource
{
    protected static ?string $model = Tagihan::class;

    protected static ?string $navigationIcon  = 'heroicon-o-document-currency-dollar';
    protected static ?string $navigationLabel = 'Tagihan';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?int $navigationSort     = 2;

    // ===========================================================
    // 🧾 FORM INPUT
    // ===========================================================
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([

            // 🔹 INFORMASI TAGIHAN
            Forms\Components\Section::make('Informasi Tagihan')
                ->icon('heroicon-o-document-text')
                ->iconColor('primary')
                ->description('Masukkan data dasar tagihan untuk siswa.')
                ->schema([
                    Forms\Components\Hidden::make('tahun_ajaran_id')
                        ->default(fn() => TahunAjaran::where('aktif', 1)->value('id'))
                        ->required(),

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->options(\App\Models\Lembaga::orderBy('nama')->pluck('nama', 'id'))
                        ->searchable()
                        ->required()
                        ->reactive(),

                    Forms\Components\Select::make('siswa_id')
                        ->label('Nama Siswa')
                        ->options(function (callable $get) {
                            if (!$get('lembaga_id')) return [];
                            return \App\Models\Siswa::where('lembaga_id', $get('lembaga_id'))
                                ->orderBy('nama')
                                ->pluck('nama', 'id');
                        })
                        ->searchable()
                        ->required()
                        ->reactive(),

                    Forms\Components\TextInput::make('kode_tagihan')
                        ->label('Kode Tagihan')
                        ->default(fn() => 'TAG-' . now()->format('YmdHis'))
                        ->disabled()
                        ->dehydrated(true)
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('jenis_tagihan_id')
                        ->label('Jenis Tagihan')
                        ->relationship('jenisTagihan', 'nama')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($set, $state) {
                            $jenis = JenisTagihan::find($state);
                            if ($jenis) {
                                $set('jumlah', $jenis->nominal_default);
                                $set('tipe', $jenis->tipe);
                                $set('total_cicilan', $jenis->total_cicilan);

                                // ✅ Tambahan untuk menghilangkan error "jenis tidak ada nilai"
                                $set('jenis', $jenis->nama);
                            }
                        }),
                    Forms\Components\Select::make('tipe')
                        ->options([
                            'bulanan' => 'Bulanan (Wajib Lunas)',
                            'angsuran' => 'Angsuran / Cicilan',
                        ])
                        ->required()
                        ->reactive(),


                    Select::make('bulan')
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
                        ->visible(fn($get) => $get('tipe') === 'bulanan')
                        ->required(fn($get) => $get('tipe') === 'bulanan')
                        ->searchable()
                        ->placeholder('Pilih Bulan')

                        // ✅ INI PENGGANTI hydrateStateUsing
                        ->afterStateHydrated(function (Select $component, $state, $record) {
                            if (! $record?->periode) return;

                            // periode: YYYY-MM
                            $bulan = substr($record->periode, 5, 2);
                            $component->state($bulan);
                        })

                        // 🔒 "all" tidak pernah terkirim (create)
                        ->dehydrateStateUsing(fn($state) => $state === 'all' ? null : $state),

                    Select::make('tahun')
                        ->label('Tahun')
                        ->options(
                            fn() => collect(range(now()->year - 1, now()->year + 1))
                                ->mapWithKeys(fn($y) => [$y => $y])
                                ->all()
                        )
                        ->visible(fn($get) => $get('tipe') === 'bulanan')
                        ->required(fn($get) => $get('tipe') === 'bulanan')

                        ->afterStateHydrated(function (Select $component, $state, $record) {
                            if (! $record?->periode) return;

                            $tahun = substr($record->periode, 0, 4);
                            $component->state($tahun);
                        }),
                    Forms\Components\TextInput::make('total_cicilan')
                        ->numeric()
                        ->visible(fn($get) => $get('tipe') === 'angsuran'),

                    Forms\Components\DatePicker::make('tanggal_tagih')
                        ->label('Tanggal Tagihan')
                        ->default(now())
                        ->required(),

                    Forms\Components\TextInput::make('jumlah')
                        ->label('Total Tagihan')
                        ->prefix('Rp')
                        ->numeric()
                        ->required()
                        ->helperText('Masukkan nominal tagihan dengan benar.'),
                ])
                ->columns(2)
                ->collapsible(),

            // 🔹 STATUS TAGIHAN
            Forms\Components\Section::make('Status Tagihan')
                ->icon('heroicon-o-clipboard-document-check')
                ->iconColor('warning')
                ->description('Atur status dan progress pembayaran tagihan.')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Status Tagihan')
                        ->options([
                            'belum_bayar' => 'Belum Bayar',
                            'menunggu'    => 'Menunggu Konfirmasi',
                            'lunas'       => 'Lunas',
                        ])
                        ->default('belum_bayar')
                        ->required()
                        ->helperText('Ubah status jika tagihan sudah dibayar.'),

                    // 🔸 Placeholder sisa tagihan otomatis
                    Forms\Components\Placeholder::make('sisa_tagihan')
                        ->label('Sisa Tagihan Saat Ini')
                        ->content(fn($record) => $record
                            ? 'Rp ' . number_format(max(0, $record->jumlah - $record->dibayar), 0, ',', '.')
                            : '-'),
                ])
                ->columns(2)
                ->collapsible(),
        ]);
    }

    // ===========================================================
    // 📊 TABEL TAGIHAN
    // ===========================================================
    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('kode_tagihan')
                    ->label('Kode')
                    ->copyable()
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('jenisTagihan.nama')
                    ->label('Jenis Tagihan')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state ? strtoupper($state) : '-')
                    ->sortable()
                    ->searchable()
                    ->color(function ($record) {
                        if (!$record->jenisTagihan) return 'gray';

                        return match ($record->jenisTagihan->tipe) {
                            'bulanan'   => 'info',     // Tagihan bebas
                            'angsuran' => 'warning',  // Tagihan dicicil
                            default   => 'gray',
                        };
                    })
                    ->icon(fn($record) => match ($record->jenisTagihan->tipe ?? null) {
                        'bulanan'   => 'heroicon-o-tag',       // icon bebas
                        'angsuran' => 'heroicon-o-banknotes', // icon cicilan
                        default   => null,
                    }),

                Tables\Columns\BadgeColumn::make('tipe')
                    ->label('Tipe')
                    ->colors([
                        'success' => 'bulanan',
                        'info'    => 'angsuran',
                    ])
                    ->icons([
                        'heroicon-o-currency-dollar' => 'bulanan',
                        'heroicon-o-arrow-path'      => 'angsuran',
                    ]),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Total Tagihan')
                    ->money('IDR', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('dibayar')
                    ->label('Sudah Dibayar')
                    ->money('IDR', true)
                    ->sortable(),

                // 🔹 Tambahan: kolom Sisa Tagihan
                Tables\Columns\TextColumn::make('sisa_tagihan')
                    ->label('Sisa Tagihan')
                    ->money('IDR', true)
                    ->getStateUsing(fn($record) => max(0, $record->jumlah - $record->dibayar))
                    ->sortable(),

                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->tipe === 'bulanan' ? $state : '-'
                    ),
                Tables\Columns\TextColumn::make('progress')
                    ->label('Progress')
                    ->html()
                    ->visible(fn($record) => $record?->tipe === 'angsuran')
                    ->formatStateUsing(function ($state, $record) {
                        if (!$record) return '';

                        $progress = round(($record->dibayar / max($record->jumlah, 1)) * 100, 2);

                        // 🎨 Tentukan warna berdasarkan persentase progress
                        if ($progress < 25) {
                            $color = '#ef4444'; // Merah
                        } elseif ($progress < 50) {
                            $color = '#facc15'; // Kuning
                        } elseif ($progress < 75) {
                            $color = '#3b82f6'; // Biru
                        } else {
                            $color = '#16a34a'; // Hijau
                        }

                        // 💡 Progress bar dengan animasi halus
                        return "
            <div style='width:100%;background:#f3f4f6;border-radius:6px;height:8px;overflow:hidden;'>
                <div style='width:{$progress}%;background:{$color};height:8px;border-radius:6px;transition:width 0.5s ease-in-out;'></div>
            </div>
            <small style='color:{$color};font-weight:600;'>
                {$progress}%
            </small>
        ";
                    }),


                Tables\Columns\TextColumn::make('progress')
                    ->label('Progress')
                    ->html()
                    ->formatStateUsing(function ($state, $record) {
                        if (!$record || $record->jumlah <= 0) {
                            return '-';
                        }

                        $progress = round(($record->dibayar / $record->jumlah) * 100, 2);

                        // 🎨 Pilih warna berdasarkan range progress
                        if ($progress < 25) {
                            $color = '#ef4444'; // merah
                        } elseif ($progress < 50) {
                            $color = '#facc15'; // kuning
                        } elseif ($progress < 75) {
                            $color = '#3b82f6'; // biru
                        } else {
                            $color = '#16a34a'; // hijau
                        }

                        // 💡 Kembalikan tampilan HTML progress bar
                        return "
            <div style='width:100%;background:#e5e7eb;border-radius:6px;height:8px;overflow:hidden;'>
                <div style='width:{$progress}%;background:{$color};height:8px;border-radius:6px;transition:width 0.4s ease;'></div>
            </div>
            <small style='color:{$color};font-weight:600;'>{$progress}%</small>
        ";
                    }),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger'  => 'belum_bayar',
                        'warning' => 'menunggu',
                        'success' => 'lunas',
                    ])
                    ->icons([
                        'heroicon-o-x-circle'     => 'belum_bayar',
                        'heroicon-o-clock'        => 'menunggu',
                        'heroicon-o-check-circle' => 'lunas',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_tagih')
                    ->label('Tanggal Tagih')
                    ->date('d M Y')
                    ->sortable(),
            ])

            // 🎚️ Filter dan urutan default
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->label('Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->searchable()
                    ->preload() // hapus jika lembaga sangat banyak
                    ->placeholder('Semua Lembaga'),

                Tables\Filters\SelectFilter::make('siswa_id')
    ->label('Siswa')
    ->relationship(
        'siswa',
        'nama',
        fn ($query, $livewire) => $query->when(
            data_get($livewire->getTableFilterState('lembaga_id'), 'value'),
            fn ($q, $lembagaId) => $q->where('lembaga_id', $lembagaId)
        )
    )
    ->searchable()
    ->preload()
    ->placeholder('Semua Siswa'),

                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'belum_bayar' => 'Belum Bayar',
                        'menunggu'    => 'Menunggu Konfirmasi',
                        'lunas'       => 'Lunas',
                    ]),

                // =========================
                // FILTER TIPE
                // =========================
                Tables\Filters\SelectFilter::make('tipe')
                    ->label('Tipe')
                    ->options([
                        'bulanan'  => 'Bulanan',
                        'angsuran' => 'Angsuran',
                    ]),

                // =========================
                // FILTER PERIODE (YYYY-MM)
                // =========================
                Tables\Filters\SelectFilter::make('periode')
                    ->label('Periode')
                    ->options(function () {

                        $tahunAjaranId = TahunAjaran::where('aktif', 1)->value('id');

                        return Tagihan::query()
                            ->whereNotNull('periode')
                            ->where('tahun_ajaran_id', $tahunAjaranId)
                            ->distinct()
                            ->orderBy('periode', 'desc')
                            ->pluck('periode')
                            ->mapWithKeys(function ($periode) {
                                // periode: YYYY-MM → label: Bulan Tahun
                                try {
                                    $label = Carbon::createFromFormat('Y-m', $periode)
                                        ->translatedFormat('F Y');
                                } catch (\Throwable $e) {
                                    $label = $periode;
                                }

                                return [$periode => ucfirst($label)];
                            })
                            ->toArray();
                    }),
            ])
            ->defaultSort('tanggal_tagih', 'desc');
    }

    // ===========================================================
    // 📄 HALAMAN
    // ===========================================================
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTagihans::route('/'),
            'create' => Pages\CreateTagihan::route('/create'),
            'edit'   => Pages\EditTagihan::route('/{record}/edit'),
        ];
    }
}
