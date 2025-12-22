<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CatatanPrestasiResource\Pages;
use App\Models\CatatanPrestasi;
use App\Models\Prestasi;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class CatatanPrestasiResource extends Resource
{
    protected static ?string $model = CatatanPrestasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Catatan Prestasi';
    protected static ?int $navigationSort = 22;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Section::make('📋 Data Prestasi Siswa')
                ->schema([
                    Forms\Components\Select::make('siswa_id')
                        ->label('Nama Siswa')
                        ->relationship('siswa', 'nama')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->helperText('Pilih siswa yang menerima prestasi.'),

                    Forms\Components\Select::make('prestasi_id')
                        ->label('Jenis Prestasi')
                        ->relationship('prestasi', 'nama_prestasi')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $prestasi = Prestasi::find($state);
                            if ($prestasi) {
                                $set('poin', $prestasi->poin);
                            }
                        }),

                    Forms\Components\Select::make('tingkat')
                        ->label('Tingkat Prestasi')
                        ->options([
                            'Sekolah' => 'Sekolah',
                            'Kabupaten' => 'Kabupaten',
                            'Provinsi' => 'Provinsi',
                            'Nasional' => 'Nasional',
                            'Internasional' => 'Internasional',
                        ])
                        ->default('Sekolah')
                        ->required(),

                    Forms\Components\TextInput::make('penghargaan')
                        ->label('Penghargaan / Peringkat')
                        ->placeholder('Contoh: Juara 1, Finalis, Harapan 2')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('poin')
                        ->label('Poin Prestasi')
                        ->numeric()
                        ->suffix('Poin')
                        ->default(0)
                        ->required()
                        ->dehydrated()
                        ->helperText('Nilai poin akan otomatis diambil dari jenis prestasi.'),

                    Forms\Components\DatePicker::make('tanggal')
                        ->label('Tanggal Prestasi')
                        ->default(now())
                        ->required(),

                    Forms\Components\Textarea::make('keterangan')
                        ->label('Nama Lomba / Keterangan')
                        ->rows(3)
                        ->placeholder('Contoh: lomba matematika'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('prestasi.nama_prestasi')
                    ->label('Jenis Prestasi')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('tingkat')
                    ->label('Tingkat')
                    ->colors([
                        'gray' => 'Sekolah',
                        'info' => 'Kabupaten',
                        'warning' => 'Provinsi',
                        'success' => 'Nasional',
                        'danger' => 'Internasional',
                    ]),

                Tables\Columns\TextColumn::make('penghargaan')
                    ->label('Penghargaan')
                    ->default('-'),

                Tables\Columns\BadgeColumn::make('poin')
                    ->label('Poin')
                    ->color(fn ($state) => $state >= 25 ? 'success' : ($state >= 15 ? 'warning' : 'gray'))
                    ->suffix(' poin')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d F Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Lomba')
                    ->limit(40)
                    ->wrap()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('siswa_id')
                    ->label('Siswa')
                    ->relationship('siswa', 'nama')
                    ->searchable(),

                Tables\Filters\SelectFilter::make('tingkat')
                    ->label('Tingkat')
                    ->options([
                        'Sekolah' => 'Sekolah',
                        'Kabupaten' => 'Kabupaten',
                        'Provinsi' => 'Provinsi',
                        'Nasional' => 'Nasional',
                        'Internasional' => 'Internasional',
                    ]),

                Tables\Filters\SelectFilter::make('prestasi_id')
                    ->label('Jenis Prestasi')
                    ->relationship('prestasi', 'nama_prestasi')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->icon('heroicon-o-eye')
                    ->color('info'),

                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil-square')
                    ->color('primary'),

                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCatatanPrestasis::route('/'),
            'create' => Pages\CreateCatatanPrestasi::route('/create'),
            'edit' => Pages\EditCatatanPrestasi::route('/{record}/edit'),
        ];
    }
}
