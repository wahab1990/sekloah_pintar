<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GuruResource\Pages;
use App\Models\Guru;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\FileUpload;

class GuruResource extends Resource
{
    protected static ?string $model = Guru::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Guru';
    protected static ?int $navigationSort = 6;

    /** Hak akses list */
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isYayasan() || $user->isAdminLembaga());
    }

    /** FORM INPUT */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Guru')
                ->schema([

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->required()
                        ->visible(fn() => auth()->user()?->isYayasan())
                        ->disabled(fn() => auth()->user()?->isAdminLembaga())
                        ->default(fn() => auth()->user()?->lembaga_id),

                    // Tidak ikut disimpan agar tidak trigger duplicate
                    Forms\Components\TextInput::make('kode_guru')
                        ->label('Kode Guru')
                        ->disabled()
                        ->dehydrated(false)
                        ->helperText('Dibuat otomatis saat pendaftaran'),

                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Lengkap')
                        ->required(),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->required(),

                    Forms\Components\TextInput::make('nip')
                        ->label('NIP')
                        ->maxLength(30),

                    Forms\Components\TextInput::make('nuptk')
                        ->label('NUPTK')
                        ->maxLength(30),

                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->revealable()
                        ->label('Password')
                        ->required(fn($record) => !$record)
                        ->dehydrated(fn($state) => filled($state))
                        ->helperText('Kosongkan jika tidak mengubah password'),

                    Forms\Components\Select::make('jenis_tugas')
                        ->label('Jenis Tugas')
                        ->options([
                            'guru_formal'    => 'Guru Formal',
                            'guru_nonformal' => 'Guru Non Formal / Pembina',
                            'pegawai'        => 'Pegawai / Staff',
                        ])
                        ->required(),

                    Forms\Components\Select::make('tipe_kepegawaian')
                        ->label('Status Kepegawaian')
                        ->options([
                            'tetap'   => 'Tetap',
                            'honor'   => 'Honor',
                            'kontrak' => 'Kontrak',
                        ])
                        ->default('honor')
                        ->required(),

                    Forms\Components\Select::make('jabatan_id')
                        ->label('Jabatan')
                        ->relationship('jabatan', 'nama')
                        ->searchable()
                        ->preload()
                        ->placeholder('Pilih Jabatan...')
                        ->required()
                        ->helperText('Pilih jabatan guru, misal: Kepala Sekolah, Wali Kelas, dll.')
                        ->createOptionForm([
                            Forms\Components\TextInput::make('nama')
                                ->label('Nama Jabatan')
                                ->required(),
                        ])
                        ->createOptionAction(function ($action) {
                            $action->modalHeading('Tambah Jabatan Baru');
                            $action->modalSubmitActionLabel('Simpan');
                            $action->modalWidth('md');
                        }),


                    Forms\Components\Section::make('Status & Pengampu')
                        ->schema([
                            Forms\Components\Toggle::make('is_guru_mapel')
                                ->label('Guru Mapel')
                                ->reactive(),

                            Forms\Components\Toggle::make('is_wali_kelas')
                                ->label('Wali Kelas')
                                ->reactive(),

                            Forms\Components\Toggle::make('is_guru_ekskul')
                                ->label('Guru Ekskul')
                                ->reactive(),

                            Forms\Components\Toggle::make('is_guru_tahfidz')
                                ->label('Guru Tahfidz')
                                ->reactive(),

                        ])
                        ->columns(4),
                  
                            Forms\Components\Select::make('mapels')
                                ->label('Mapel yang Diampu')
                                ->multiple()
                                ->relationship('mapels', 'nama_mapel')
                                ->preload()
                                ->searchable()
                                ->visible(fn($get) => $get('is_guru_mapel'))
                                ->requiredIf('is_guru_mapel', true)
                                ->helperText('Pilih mapel jika guru ini adalah guru mapel.'),
                            Forms\Components\Select::make('kelasMengajar')
                                ->label('Kelas yang Diajar')
                                ->multiple()
                                ->relationship('kelasMengajar', 'nama_kelas')
                                ->preload()
                                ->searchable()
                                ->visible(fn($get) => $get('is_guru_mapel'))
                                ->requiredIf('is_guru_mapel', true)
                                ->helperText('Pilih kelas yang diajar jika guru mapel.'),
                            Forms\Components\Select::make('ekstrakurikulers')
                                ->label('Ekstrakurikuler Binaan')
                                ->multiple()
                                ->relationship('ekstrakurikulers', 'nama')
                                ->preload()
                                ->searchable()
                                ->visible(fn($get) => $get('is_guru_ekskul'))
                                ->requiredIf('is_guru_ekskul', true)
                                ->helperText('Pilih ekskul jika guru ini membina ekskul.'),
                            Forms\Components\Select::make('kelasMengajar_ekskul')
                                ->label('Kelas yang Diajar Ekskul')
                                ->multiple()
                                ->relationship('kelasMengajar', 'nama_kelas')
                                ->preload()
                                ->searchable()
                                ->visible(fn($get) => $get('is_guru_ekskul'))
                                ->helperText('Pilih kelas jika guru ekskul.'),
                        ])
                        ->columns(2),
                     
                    FileUpload::make('foto')
                        ->label('Foto Guru')
                        ->image()
                        ->imageEditor()
                        ->directory('guru')
                        ->maxSize(2048),

                    Forms\Components\TextInput::make('telepon')
                        ->label('Telepon'),

                    Forms\Components\Textarea::make('alamat')
                        ->label('Alamat'),

                ])
                ->columns(2);        

    }

    /** TABEL */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->circular()
                    ->size(46)
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Guru')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->email),

                // Tables\Columns\TextColumn::make('niy')
                //     ->label('NIY')
                //     ->copyable()
                //     ->sortable()
                //     ->searchable(),

                Tables\Columns\BadgeColumn::make('lembaga.nama')
                    ->label('Unit')
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('jabatan.nama')
                    ->label('Jabatan')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_guru_mapel')
                    ->boolean()
                    ->label('Mapel'),

                Tables\Columns\IconColumn::make('is_wali_kelas')
                    ->boolean()
                    ->label('Wali'),

                Tables\Columns\IconColumn::make('is_guru_ekskul')
                    ->boolean()
                    ->label('Ekskul'),

                Tables\Columns\IconColumn::make('is_guru_tahfidz')
                    ->boolean()
                    ->label('Tahfidz'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'aktif',
                        'danger'  => 'nonaktif',
                        'warning' => 'cuti',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('telepon')
                    ->label('No. WA')
                    ->formatStateUsing(fn($state) => $state ? "+62" . ltrim($state, '0') : '-')
                    ->copyable(),

            ])


            ->filters([
                SelectFilter::make('jenis_tugas')
                    ->label('Jenis Tugas')
                    ->options([
                        'guru_formal' => 'Guru Formal',
                        'guru_nonformal' => 'Non Formal',
                        'pegawai' => 'Pegawai',
                    ]),
            ])

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn() => auth()->user()?->isYayasan()),
            ]);
    }

    /** CRUD PAGE */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGurus::route('/'),
            'create' => Pages\CreateGuru::route('/create'),
            'edit'   => Pages\EditGuru::route('/{record}/edit'),
        ];
    }
}
