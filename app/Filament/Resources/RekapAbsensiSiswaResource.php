<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RekapAbsensiSiswaResource\Pages;
use App\Models\RekapAbsensiSiswa;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Form;

class RekapAbsensiSiswaResource extends Resource
{
    protected static ?string $model = RekapAbsensiSiswa::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Rekap & Statistik';
    protected static ?string $navigationLabel = 'Rekap Absensi Siswa';
    protected static ?int $navigationSort = 40;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('siswa_id')
                ->label('Nama Siswa')
                ->relationship('siswa', 'nama')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga')
                ->relationship('lembaga', 'nama')
                ->disabled()
                ->required(),

            Forms\Components\Select::make('tahun_ajaran_id')
                ->label('Tahun Ajaran')
                ->options(TahunAjaran::pluck('nama', 'id'))
                ->searchable()
                ->required(),

            Forms\Components\Select::make('semester')
                ->label('Semester')
                ->options([
                    'ganjil' => 'Ganjil',
                    'genap' => 'Genap',
                ])
                ->required(),

            Forms\Components\TextInput::make('total_hadir')->numeric()->label('Hadir'),
            Forms\Components\TextInput::make('total_terlambat')->numeric()->label('Terlambat'),
            Forms\Components\TextInput::make('total_izin')->numeric()->label('Izin'),
            Forms\Components\TextInput::make('total_sakit')->numeric()->label('Sakit'),
            Forms\Components\TextInput::make('total_alpha')->numeric()->label('Alpha'),

            Forms\Components\TextInput::make('persentase_kehadiran')
                ->label('Persentase Kehadiran (%)')
                ->numeric()
                ->step(0.01)
                ->suffix('%')
                ->disabled(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->badge(),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->badge(),

                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->badge()
                    ->color(fn($state) => $state === 'ganjil' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('total_hadir')->label('Hadir')->alignCenter()->color('success'),
                Tables\Columns\TextColumn::make('total_terlambat')->label('Terlambat')->alignCenter()->color('warning'),
                Tables\Columns\TextColumn::make('total_izin')->label('Izin')->alignCenter()->color('info'),
                Tables\Columns\TextColumn::make('total_sakit')->label('Sakit')->alignCenter()->color('gray'),
                Tables\Columns\TextColumn::make('total_alpha')->label('Alpha')->alignCenter()->color('danger'),

                Tables\Columns\TextColumn::make('persentase_kehadiran')
                    ->label('Kehadiran')
                    ->formatStateUsing(fn($state) => number_format($state, 2) . '%')
                    ->html()
                    ->extraAttributes(['class' => 'w-32'])
                    ->formatStateUsing(function ($state) {
                        $warna = $state >= 90 ? 'bg-green-500' : ($state >= 75 ? 'bg-yellow-500' : 'bg-red-500');
                        return "
            <div class='w-full bg-gray-200 rounded-full h-3 relative'>
                <div class='{$warna} h-3 rounded-full' style='width: {$state}%;'></div>
                <span class='absolute inset-0 text-[10px] text-center text-white font-bold leading-3'>
                    {$state}%
                </span>
            </div>
        ";
                    }),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')->relationship('lembaga', 'nama')->label('Lembaga'),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')->relationship('tahunAjaran', 'nama')->label('Tahun Ajaran'),
                Tables\Filters\SelectFilter::make('semester')->options(['ganjil' => 'Ganjil', 'genap' => 'Genap']),
            ])
            ->defaultSort('total_hadir', 'desc')
            ->paginationPageOptions([10, 25, 50]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRekapAbsensiSiswas::route('/'),
        ];
    }
}
