<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembayaranResource\Pages;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Form;

class PembayaranResource extends Resource
{
    protected static ?string $model = Pembayaran::class;

    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Pembayaran';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?int $navigationSort     = 8;

    public static function form(Form $form): Form
    {
        return $form->schema([

            // =============================
            // 👩‍🎓 DATA SISWA & TAGIHAN
            // =============================
            Forms\Components\Section::make('Data Siswa & Tagihan')
                ->icon('heroicon-o-user-circle')
                ->iconColor('success')
                ->description('Pilih siswa dan tagihan yang akan dibayar.')
                ->schema([

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->options(\App\Models\Lembaga::orderBy('nama')->pluck('nama', 'id'))
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => [
                            $set('siswa_id', null),
                            $set('tagihan_id', null),
                        ]),

                    Forms\Components\Select::make('siswa_id')
                        ->label('Nama Siswa')
                        ->options(function (callable $get) {
                            if (! $get('lembaga_id')) return [];
                            return \App\Models\Siswa::where('lembaga_id', $get('lembaga_id'))
                                ->orderBy('nama')
                                ->pluck('nama', 'id');
                        })
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('tagihan_id', null)),

                    Forms\Components\Select::make('tagihan_id')
                        ->label('Tagihan Aktif')
                        ->options(function (callable $get) {

                            if (! $get('siswa_id')) return [];

                            return \App\Models\Tagihan::where('siswa_id', $get('siswa_id'))
                                ->whereIn('status', ['menunggu', 'cicilan', 'belum_bayar'])
                                ->orderByDesc('tanggal_tagih')
                                ->get()
                                ->mapWithKeys(function ($t) {

                                    $sisa = max(0, $t->jumlah - $t->dibayar);

                                    $label = "{$t->jenis}";
                                    if ($t->tipe === 'bulanan' && $t->periode) {
                                        $label .= " ({$t->periode})";
                                    }

                                    $label .= " | Sisa: Rp " . number_format($sisa, 0, ',', '.');

                                    return [$t->id => $label];
                                });
                        })
                        ->searchable()
                        ->required()
                        ->reactive(),

                ])
                ->columns(3),

            // =============================
            // ℹ️ INFO TAGIHAN (READ ONLY)
            // =============================
            Forms\Components\Section::make('Informasi Tagihan')
                ->icon('heroicon-o-information-circle')
                ->iconColor('info')
                ->visible(fn($get) => filled($get('tagihan_id')))
                ->schema([

                    Forms\Components\Placeholder::make('info_tagihan')
                        ->content(function ($get) {

                            $tagihan = \App\Models\Tagihan::find($get('tagihan_id'));
                            if (! $tagihan) return '-';

                            $sisa = max(0, $tagihan->jumlah - $tagihan->dibayar);

                            return
                                "Jenis Tagihan : {$tagihan->jenis}\n" .
                                "Tipe          : " . strtoupper($tagihan->tipe) . "\n" .
                                "Total         : Rp " . number_format($tagihan->jumlah, 0, ',', '.') . "\n" .
                                "Dibayar       : Rp " . number_format($tagihan->dibayar, 0, ',', '.') . "\n" .
                                "Sisa          : Rp " . number_format($sisa, 0, ',', '.');
                        }),
                    Forms\Components\Placeholder::make('history_pembayaran')
                        ->content(function ($get) {

                            if (! $get('siswa_id')) {
                                return '-';
                            }

                            $pembayarans = \App\Models\Pembayaran::with('tagihan')
                                ->whereHas(
                                    'tagihan',
                                    fn($q) =>
                                    $q->where('siswa_id', $get('siswa_id'))
                                )
                                ->orderByDesc('tanggal_bayar')
                                ->limit(20)
                                ->get();

                            if ($pembayarans->isEmpty()) {
                                return new HtmlString('<i>Belum ada riwayat pembayaran</i>');
                            }

                            $html = "
        <div class='overflow-x-auto'>
        <table class='min-w-full text-sm border rounded'>
            <thead class='bg-gray-100'>
                <tr>
                    <th class='px-2 py-1 border'>Tanggal</th>
                    <th class='px-2 py-1 border'>Tagihan</th>
                    <th class='px-2 py-1 border'>Tipe</th>
                    <th class='px-2 py-1 border'>Jumlah</th>
                    <th class='px-2 py-1 border'>Metode</th>
                    <th class='px-2 py-1 border'>Status</th>
                </tr>
            </thead>
            <tbody>
        ";

                            foreach ($pembayarans as $p) {
                                $html .= "
                <tr>
                    <td class='px-2 py-1 border'>{$p->tanggal_bayar->format('d/m/Y H:i')}</td>
                    <td class='px-2 py-1 border'>
                        {$p->tagihan->jenis}
                        " . ($p->tagihan->periode ? "({$p->tagihan->periode})" : "") . "
                    </td>
                    <td class='px-2 py-1 border'>{$p->tagihan->tipe}</td>
                    <td class='px-2 py-1 border text-right'>
                        Rp " . number_format($p->jumlah, 0, ',', '.') . "
                    </td>
                    <td class='px-2 py-1 border'>{$p->metode}</td>
                    <td class='px-2 py-1 border'>{$p->status}</td>
                </tr>
            ";
                            }

                            $html .= '</tbody></table></div>';

                            return new HtmlString($html);
                        })

                        ->columnSpanFull(),
                ]),

            // =============================
            // 💳 DETAIL PEMBAYARAN
            // =============================
            Forms\Components\Section::make('Detail Pembayaran')
                ->icon('heroicon-o-credit-card')
                ->iconColor('warning')
                ->description('Masukkan detail pembayaran.')
                ->schema([

                    Forms\Components\DateTimePicker::make('tanggal_bayar')
                        ->label('Tanggal Pembayaran')
                        ->default(now())
                        ->required(),

                    Forms\Components\Select::make('metode')
                        ->label('Metode Pembayaran')
                        ->options([
                            'tunai'    => 'Tunai',
                            'transfer' => 'Transfer Bank',
                            'tripay'   => 'Virtual Akun Tripay',
                            'saldo'    => 'Saldo Siswa',
                        ])
                        ->required()
                        ->reactive(),

                    Forms\Components\Placeholder::make('info_saldo')
                        ->label('Saldo Siswa')
                        ->content(
                            fn($get) =>
                            $get('siswa_id')
                                ? 'Rp ' . number_format(\App\Models\Siswa::find($get('siswa_id'))->saldo_tabungan ?? 0, 0, ',', '.')
                                : '-'
                        )
                        ->visible(fn($get) => $get('metode') === 'saldo')
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('jumlah')
                        ->label('Nominal Pembayaran')
                        ->numeric()
                        ->required()
                        ->prefix('Rp')
                        ->reactive()
                        ->helperText(function ($get) {
                            $tagihan = \App\Models\Tagihan::find($get('tagihan_id'));
                            if ($tagihan) {
                                $sisa = $tagihan->jumlah - $tagihan->dibayar;
                                return '💡 Sisa tagihan: Rp ' . number_format($sisa, 0, ',', '.');
                            }
                            return null;
                        })
                        ->rule(function ($get) {
                            return function ($attribute, $value, $fail) use ($get) {

                                $tagihan = \App\Models\Tagihan::find($get('tagihan_id'));
                                if (! $tagihan) return;

                                $sisa = $tagihan->jumlah - $tagihan->dibayar;

                                if ($value > $sisa) {
                                    $fail("Jumlah pembayaran tidak boleh melebihi sisa tagihan (Rp " . number_format($sisa, 0, ',', '.') . ").");
                                }

                                if ($tagihan->tipe === 'bulanan' && $value < $sisa) {
                                    $fail('Tagihan bulanan wajib dibayar lunas.');
                                }

                                if ($get('metode') === 'saldo') {
                                    $siswa = \App\Models\Siswa::find($get('siswa_id'));
                                    if ($siswa && $value > $siswa->saldo_tabungan) {
                                        $fail("Saldo siswa tidak mencukupi.");
                                    }
                                }
                            };
                        }),

                    Forms\Components\FileUpload::make('bukti')
                        ->label('Bukti Pembayaran')
                        ->directory('bukti_pembayaran')
                        ->image()
                        ->required(fn($get) => $get('metode') === 'transfer')
                        ->visible(fn($get) => $get('metode') === 'transfer')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->collapsible(),
        ]);
    }


    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tagihan.siswa.nama')
                    ->label('Nama Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('tagihan.kode_tagihan')
                    ->label('Kode Tagihan')
                    ->copyable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tagihan.jenis')
                    ->label('Jenis Tagihan')
                    ->badge()
                    ->color(fn($state) => $state === 'SPP' ? 'success' : 'info'),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Pembayaran')
                    ->money('IDR', true)
                    ->sortable(),

                Tables\Columns\TextColumn::make('metode')
                    ->label('Metode')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'tunai' => 'gray',
                        'transfer' => 'warning',
                        'tripay' => 'success',
                        'saldo' => 'info',
                        default => 'secondary'
                    }),

                Tables\Columns\TextColumn::make('tanggal_bayar')
                    ->label('Tanggal Bayar')
                    ->date('d M Y H:i')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status Pembayaran')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'berhasil',
                        'danger'  => 'gagal',
                    ])
                    ->icons([
                        'heroicon-o-clock'        => 'pending',
                        'heroicon-o-check-circle' => 'berhasil',
                        'heroicon-o-x-circle'     => 'gagal',
                    ]),
            ])
            ->defaultSort('tanggal_bayar', 'desc')

            ->actions([


                Tables\Actions\Action::make('verify')
                    ->label('Verifikasi Manual')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->metode === 'transfer' && $record->status === 'pending')
                    ->modalHeading('Verifikasi Pembayaran Manual')
                    ->modalContent(fn($record) => new HtmlString(
                        '<div class="text-center space-y-4">
            <h2 class="font-semibold text-lg">Bukti Pembayaran</h2>' .
                            ($record->bukti
                                ? '<img src="' . asset('storage/' . $record->bukti) . '" class="max-h-72 rounded-lg shadow">'
                                : '<p class="text-red-500">❌ Bukti tidak ada</p>'
                            ) .
                            '</div>'
                    ))
                    ->modalSubmitAction(false)
                    ->modalActions([

                        /* ==========================================================
         * ⬆️ TERIMA PEMBAYARAN MANUAL
         * ========================================================== */
                        Tables\Actions\Action::make('accept')
                            ->label('Terima Pembayaran')
                            ->color('success')
                            ->icon('heroicon-o-check')
                            ->action(function ($record) {

                                // Jika sudah berhasil → hentikan
                                if ($record->status === 'berhasil') {
                                    Notification::make()
                                        ->title('Tidak bisa diverifikasi ulang')
                                        ->danger()
                                        ->body('Pembayaran ini sudah diverifikasi sebelumnya.')
                                        ->send();
                                    return;
                                }

                                DB::transaction(function () use ($record) {

                                    /* ----------------------------------------------------
                     * 1. Update status pembayaran → berhasil
                     * ---------------------------------------------------- */
                                    $record->update([
                                        'status' => 'berhasil',
                                    ]);

                                    $tagihan = $record->tagihan;
                                    $siswa   = $tagihan->siswa;

                                    /* ----------------------------------------------------
                     * 2. Tambah pembayaran ke tagihan
                     * ---------------------------------------------------- */
                                    $tagihan->increment('dibayar', $record->jumlah);

                                    $tagihan->update([
                                        'status' => $tagihan->dibayar >= $tagihan->jumlah ? 'lunas' : 'menunggu'
                                    ]);
                                });

                                Notification::make()
                                    ->title('Pembayaran Berhasil Diverifikasi')
                                    ->success()
                                    ->body("Pembayaran sebesar Rp " . number_format($record->jumlah, 0, ',', '.') . " telah masuk kas.")
                                    ->send();
                            }),

                        /* ==========================================================
         * ❌ TOLAK PEMBAYARAN
         * ========================================================== */
                        Tables\Actions\Action::make('reject')
                            ->label('Tolak')
                            ->color('danger')
                            ->icon('heroicon-o-x-mark')
                            ->form([
                                Forms\Components\Textarea::make('reason')->label('Alasan')->required(),
                            ])
                            ->action(function ($record, $data) {

                                $record->update([
                                    'status'     => 'gagal',
                                    'keterangan' => $data['reason'],
                                ]);

                                Notification::make()
                                    ->title('Pembayaran Ditolak')
                                    ->danger()
                                    ->body('Alasan: ' . $data['reason'])
                                    ->send();
                            }),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPembayarans::route('/'),
            'create' => Pages\CreatePembayaran::route('/create'),
            'edit'   => Pages\EditPembayaran::route('/{record}/edit'),
        ];
    }
}
