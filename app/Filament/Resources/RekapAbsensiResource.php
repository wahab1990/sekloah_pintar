<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RekapAbsensiResource\Pages;
use App\Models\RekapAbsensi;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class RekapAbsensiResource extends Resource
{
    protected static ?string $model = RekapAbsensi::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Rekap & Statistik';
    protected static ?string $navigationLabel = 'Rekap Harian Lembaga';
    protected static ?int $navigationSort = 41;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->badge(),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->badge(),

                Tables\Columns\TextColumn::make('hadir')->label('Hadir')->color('success')->alignCenter(),
                Tables\Columns\TextColumn::make('terlambat')->label('Terlambat')->color('warning')->alignCenter(),
                Tables\Columns\TextColumn::make('izin')->label('Izin')->color('info')->alignCenter(),
                Tables\Columns\TextColumn::make('sakit')->label('Sakit')->color('gray')->alignCenter(),
                Tables\Columns\TextColumn::make('alpha')->label('Alpha')->color('danger')->alignCenter(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')->relationship('lembaga', 'nama')->label('Lembaga'),
                Tables\Filters\SelectFilter::make('tahun_ajaran_id')->relationship('tahunAjaran', 'nama')->label('Tahun Ajaran'),
            ])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRekapAbsensis::route('/'),
        ];
    }
}
