<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CetakRaporSmpResource\Pages;
use App\Models\Siswa;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CetakRaporSmpResource extends Resource
{
    protected static ?string $model = Siswa::class;
    protected static ?string $navigationGroup = 'Cetak Rapor';
    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?string $navigationLabel = 'SMP';
    protected static ?int $navigationSort = 20;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isYayasan() ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Hanya siswa SMP
        $query->whereHas('lembaga', fn($q) => $q->where('jenis', 'smp'));

        return $query->with(['lembaga', 'kelas']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->label('Nama Siswa')->searchable(),
                Tables\Columns\TextColumn::make('nisn')->label('NISN'),
                Tables\Columns\TextColumn::make('kelas.nama_kelas')->label('Kelas')->sortable(),
                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()?->isYayasan()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kelas_id')
                    ->label('Filter Kelas')
                    ->relationship('kelas', 'nama_kelas')
                    ->searchable(),
            ])
            ->actions([
                Action::make('cetak')
                    ->label('Cetak Rapor')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn($record) => route('guru.rapor.cetak.smp', $record->id))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('cetak_massal')
                    ->label('Cetak Massal')
                    ->icon('heroicon-o-archive-box-arrow-down')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->action(fn(Collection $records) => static::cetakMassal($records))
                    ->deselectRecordsAfterCompletion(),
            ]);
    }
public static function canViewAny(): bool
{
    return false;
}

    public static function cetakMassal(Collection $records)
    {
        return \App\Filament\Resources\CetakRaporSdResource::cetakMassal($records);
        // 🔁 Menggunakan fungsi massal versi SD yang sudah sempurna — hanya filter lembaga SMP di query
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCetakRaporSmps::route('/'),
        ];
    }
}
