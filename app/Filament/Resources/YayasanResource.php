<?php

namespace App\Filament\Resources;

use App\Models\Yayasan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\FileUpload;
use Filament\Support\Enums\MaxWidth;

class YayasanResource extends Resource
{
    protected static ?string $model = Yayasan::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Profil Yayasan';
    protected static ?int $navigationSort = 1;

    /**
     * 🚀 Atur form agar full width di panel admin
     */
    public static function getMaxContentWidth(): MaxWidth|string|null
    {
        return MaxWidth::Full;
    }

    /** 🔒 Hanya user dengan peran "yayasan" yang bisa melihat */
    public static function canViewAny(): bool
    {
        return auth()->user()?->isYayasan();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                Tabs::make('Tabs')
                    ->persistTabInQueryString()
                    ->tabs([
                        // 🏫 Profil Umum
                        Tab::make('Profil Yayasan')->schema([
                            Section::make('Informasi Umum')->schema([
                                Forms\Components\TextInput::make('nama')
                                    ->label('Nama Yayasan')
                                    ->required()
                                    ->maxLength(150)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('kepala_yayasan')
                                    ->label('Kepala Yayasan')
                                    ->maxLength(100),

                                Forms\Components\Textarea::make('deskripsi')
                                    ->label('Deskripsi / Motto')
                                    ->rows(3)
                                    ->placeholder('Tuliskan deskripsi singkat atau motto yayasan...')
                                    ->columnSpanFull(),
                            ])->columns(2),
                        ]),

                        // 📞 Kontak & Alamat
                        Tab::make('Kontak & Alamat')->schema([
                            Section::make('Informasi Kontak')->schema([
                                Forms\Components\Textarea::make('alamat')
                                    ->label('Alamat Lengkap')
                                    ->rows(2)
                                    ->columnSpanFull(),

                                Forms\Components\TextInput::make('maps')
                                    ->label('Google Maps (Embed / Link)')
                                    ->placeholder('https://maps.google.com/... atau koordinat')
                                    ->maxLength(555),

                                Forms\Components\TextInput::make('telepon')
                                    ->label('Telepon')
                                    ->maxLength(30),

                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->maxLength(100),
                            ])->columns(2),
                        ]),

                        // 💳 Pembayaran & WhatsApp
                        Tab::make('Pembayaran & Notifikasi')->schema([
                            Section::make('Transfer Bank')->schema([
                                Forms\Components\TextInput::make('bank')
                                    ->label('Nama Bank')
                                    ->placeholder('Contoh: BSI'),

                                Forms\Components\TextInput::make('no_rekening')
                                    ->label('Nomor Rekening')
                                    ->placeholder('1234567890'),

                                Forms\Components\TextInput::make('atas_nama')
                                    ->label('Atas Nama')
                                    ->placeholder('Nama Rekening')
                            ])->columns(2),

                            Section::make('Pembayaran Online (Tripay)')
                                ->description('Pengaturan pembayaran otomatis menggunakan Tripay.')
                                ->schema([

                                    Forms\Components\TextInput::make('tripay_merchant_code')
                                        ->label('Tripay Merchant Code')
                                        ->placeholder('Contoh: T0001')
                                        ->required(),

                                    Forms\Components\TextInput::make('tripay_api_key')
                                        ->label('Tripay API Key')
                                        ->password()
                                        ->revealable()
                                        ->required()
                                        ->placeholder('Kunci API dari dashboard Tripay'),

                                    Forms\Components\TextInput::make('tripay_private_key')
                                        ->label('Tripay Private Key')
                                        ->password()
                                        ->revealable()
                                        ->required()
                                        ->placeholder('Private Key dari Dashboard Tripay'),

                                    Forms\Components\Toggle::make('tripay_sandbox')
                                        ->label('Mode Sandbox')
                                        ->helperText('✅ ON = Testing / ❗ OFF = Transaksi Real')
                                        ->default(true),

                                ])->columns(2),


                            Section::make('Notifikasi WhatsApp (Fonnte)')->schema([
                                Forms\Components\TextInput::make('fonnte_token')
                                    ->label('Fonnte API Token')
                                    ->password()
                                    ->revealable()
                                    ->placeholder('Masukkan Token WA Gateway'),
                            ]),
                        ]),

                        // 🖼️ Logo
                        Tab::make('Identitas Visual')->schema([
                            Section::make('Logo & Tampilan')->schema([
                                FileUpload::make('logo')
                                    ->label('Logo Yayasan')
                                    ->image()
                                    ->directory('yayasan')
                                    ->visibility('public')
                                    ->imageEditor()
                                    ->imageResizeMode('contain')
                                    ->imageCropAspectRatio('1:1')
                                    ->maxSize(2048)
                                    ->columnSpan(1),

                                Forms\Components\ViewField::make('preview')
                                    ->view('filament.forms.components.yayasan-logo-preview')
                                    ->label('Pratinjau Logo')
                                    ->columnSpan(1),
                            ])->columns(2),
                        ]),
                    ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->height(40)
                    ->defaultImageUrl(asset('images/logo.png')),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Yayasan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kepala_yayasan')
                    ->label('Kepala Yayasan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('telepon')
                    ->label('Telepon')
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->sortable(),
            ])
            ->defaultSort('nama', 'asc')
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah Profil')
                    ->icon('heroicon-o-pencil-square'),
            ])
            ->bulkActions([])
            ->emptyStateHeading('Belum ada data Yayasan')
            ->emptyStateDescription('Tambahkan data profil yayasan terlebih dahulu.');
    }

    public static function getPages(): array
    {
        return [
            'index' => YayasanResource\Pages\ListYayasans::route('/'),
            'edit'  => YayasanResource\Pages\EditYayasan::route('/{record}/edit'),
        ];
    }

    /** ✅ Nonaktifkan create/delete agar hanya 1 data utama */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
