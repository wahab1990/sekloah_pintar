<?php

namespace App\Filament\Resources;

use App\Models\Setting;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Tabs;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan';
    protected static ?int $navigationSort = 99;

    // 🔐 Hanya Yayasan & Lembaga yang bisa melihat
    public static function canViewAny(): bool
    {
        $u = auth()->user();
        return $u && ($u->isYayasan() || $u->isAdminLembaga());
    }

    // 🔎 Filter berdasarkan lembaga
    public static function getEloquentQuery(): Builder
    {
        $u = auth()->user();
        $query = parent::getEloquentQuery();

        if ($u && $u->isAdminLembaga() && $u->lembaga_id) {
            $query->where('lembaga_id', $u->lembaga_id);
        }

        return $query->with(['lembaga', 'tahunAjaranAktif']);
    }

    // ⚙️ Form
    public static function form(Form $form): Form
    {
        $u = auth()->user();

        return $form->schema([
            Tabs::make('SettingsTabs')
                ->tabs([
                    // 🏫 Identitas Sekolah
                    Tabs\Tab::make('Identitas Sekolah')
                        ->icon('heroicon-o-building-library')
                        ->schema([
                            Forms\Components\Select::make('lembaga_id')
                                ->label('Lembaga')
                                ->relationship('lembaga', 'nama')
                                ->options(fn() => Lembaga::pluck('nama', 'id'))
                                ->visible(fn() => $u->isYayasan())
                                ->required(),

                            Forms\Components\TextInput::make('nama_sekolah')
                                ->label('Nama Sekolah / Madin / SMP')
                                ->required(),

                            Forms\Components\Textarea::make('alamat')
                                ->label('Alamat Lengkap')
                                ->rows(2)
                                ->columnSpanFull(),

                            Forms\Components\TextInput::make('telepon')->label('Telepon'),
                            Forms\Components\TextInput::make('email')->label('Email Sekolah'),
                        ])
                        ->columns(2),
                    // 💳 Pembayaran & 📢 Notifikasi
                    Tabs\Tab::make('Pembayaran & Notifikasi')
                        ->icon('heroicon-o-credit-card')
                        ->schema([
                            Forms\Components\Section::make('Pembayaran Online (Duitku)')
                                ->schema([
                                    Forms\Components\TextInput::make('duitku_merchant_code')
                                        ->label('Merchant Code')
                                        ->maxLength(190)
                                        ->placeholder('Masukkan Merchant Code dari Dashboard Duitku'),

                                    Forms\Components\TextInput::make('duitku_api_key')
                                        ->label('API Key')
                                        ->password()
                                        ->revealable()
                                        ->maxLength(250)
                                        ->placeholder('Masukkan API Key')
                                        ->helperText('API Key dapat dilihat di menu Developers → API Key pada dashboard Duitku.'),

                                    Forms\Components\Toggle::make('duitku_sandbox')
                                        ->label('Mode Sandbox (Testing)')
                                        ->helperText('✅ ON = mode testing, ❗ OFF = mode real transaksi.'),
                                ])
                                ->columns(2),
                            Forms\Components\Section::make('Pembayaran Transfer Manual')
                                ->description('Digunakan saat siswa memilih metode transfer manual.')
                                ->schema([

                                    Forms\Components\TextInput::make('bank')
                                        ->label('Nama Bank')
                                        ->placeholder('Contoh: BSI, BNI, BRI, Mandiri')
                                        ->maxLength(100),

                                    Forms\Components\TextInput::make('no_rekening')
                                        ->label('Nomor Rekening')
                                        ->placeholder('Contoh: 1234567890')
                                        ->maxLength(50),

                                    Forms\Components\TextInput::make('atas_nama')
                                        ->label('Atas Nama Rekening')
                                        ->placeholder('Contoh: Yayasan Nurul Bayan')
                                        ->maxLength(190),

                                ])
                                ->columns(3),


                            Forms\Components\Section::make('Notifikasi WhatsApp (Fonnte)')
                                ->schema([
                                    Forms\Components\TextInput::make('fonnte_token')
                                        ->label('Fonnte API Token')
                                        ->password()
                                        ->revealable()
                                        ->placeholder('Masukkan Token API Fonnte')
                                        ->helperText('Token dapat dilihat di: https://fonnte.com/dashboard'),
                                ])
                                ->columns(1),
                        ]),

                    // 🎨 Tampilan Visual
                    Tabs\Tab::make('Visual')
                        ->icon('heroicon-o-swatch')
                        ->schema([
                            Forms\Components\FileUpload::make('logo')
                                ->label('Logo Sekolah')
                                ->image()
                                ->directory('settings')
                                ->imageEditor(),

                            Forms\Components\ColorPicker::make('warna_tema')
                                ->label('Warna Tema Filament')
                                ->default('#2563eb'),

                            Forms\Components\Textarea::make('motto')
                                ->label('Motto / Tagline')
                                ->rows(2)
                                ->placeholder('Contoh: Cerdas, Berkarakter, dan Religius.'),
                        ])
                        ->columns(2),

                    // 👨‍🏫 Kepala Sekolah
                    Tabs\Tab::make('Kepala Sekolah')
                        ->icon('heroicon-o-user')
                        ->schema([
                            Forms\Components\TextInput::make('nama_kepala')
                                ->label('Nama Kepala Sekolah / Madin'),

                            Forms\Components\TextInput::make('nip_kepala')
                                ->label('NIP Kepala Sekolah'),

                            Forms\Components\FileUpload::make('ttd_kepala')
                                ->label('Tanda Tangan Kepala Sekolah')
                                ->directory('settings')
                                ->image()
                                ->imageEditor(),
                        ])
                        ->columns(2),

                    // 🧾 Dokumen Rapor
                    Tabs\Tab::make('Rapor & Dokumen')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Forms\Components\FileUpload::make('kop_surat')
                                ->label('Kop Surat Rapor')
                                ->directory('settings')
                                ->image(),

                            Forms\Components\Select::make('tahun_ajaran_aktif_id')
                                ->label('Tahun Ajaran Aktif')
                                ->relationship('tahunAjaranAktif', 'nama')
                                ->options(
                                    TahunAjaran::orderByDesc('id')
                                        ->get()
                                        ->mapWithKeys(fn($t) => [$t->id => $t->nama . ' (' . $t->semester . ')'])
                                )
                                ->required()
                                ->helperText('Tahun ajaran ini akan digunakan otomatis untuk input & cetak rapor.'),
                        ])
                        ->columns(2),
                ])
                ->activeTab(1)
                ->columnSpanFull(),
        ]);
    }

    // 📋 Tabel
    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('lembaga.nama')
                ->label('Lembaga')
                ->sortable()
                ->searchable(),

            Tables\Columns\ImageColumn::make('logo')
                ->label('Logo')
                ->circular(),

            Tables\Columns\ColorColumn::make('warna_tema')
                ->label('Tema'),

            Tables\Columns\TextColumn::make('tahunAjaranAktif.nama')
                ->label('Tahun Ajaran Aktif')
                ->formatStateUsing(
                    fn($state, $record) =>
                    $record->tahunAjaranAktif
                        ? $record->tahunAjaranAktif->nama . ' (' . $record->tahunAjaranAktif->semester . ')'
                        : '-'
                ),

            Tables\Columns\TextColumn::make('nama_kepala')
                ->label('Kepala Sekolah'),
        ])
            ->defaultSort('lembaga.nama')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square'),
            ])
            ->bulkActions([]);
    }

    // 📄 Halaman
    public static function getPages(): array
    {
        return [
            'index' => SettingResource\Pages\ListSettings::route('/'),
            'edit'  => SettingResource\Pages\EditSetting::route('/{record}/edit'),
        ];
    }

    // ❌ Tidak bisa dihapus
    public static function canDelete($record): bool
    {
        return false;
    }

    // 🔒 Otomatis isi lembaga_id jika admin lembaga
    protected static function booted(): void
    {
        static::creating(function ($record) {
            $u = auth()->user();
            if ($u->isAdminLembaga() && empty($record->lembaga_id)) {
                $record->lembaga_id = $u->lembaga_id;
            }
        });
    }
}
