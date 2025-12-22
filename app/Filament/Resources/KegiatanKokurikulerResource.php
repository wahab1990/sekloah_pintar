<?php

namespace App\Filament\Resources;

use App\Models\KegiatanKokurikuler;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class KegiatanKokurikulerResource extends Resource
{
    protected static ?string $model = KegiatanKokurikuler::class;
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Kurikulum Merdeka';
    protected static ?string $navigationLabel = 'Kegiatan Ko-Kurikuler';
    protected static ?int $navigationSort = 4;
public static function canViewAny(): bool
{
    return false;
}
    // 🔐 Role akses
    // public static function canViewAny(): bool
    // {
    //     $user = auth()->user();
    //     return $user && ($user->isYayasan() || $user->isAdminLembaga());
    // }

    // 🧩 Form Input
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Kegiatan Ko-Kurikuler')
                ->description('Masukkan informasi kegiatan non-akademik yang dilakukan di SD.')
                ->schema([
                    Forms\Components\Select::make('lembaga_id')
                        ->relationship('lembaga', 'nama')
                        ->label('Lembaga')
                        ->visible(fn () => auth()->user()->isYayasan())
                        ->required(),

                    Forms\Components\TextInput::make('nama_kegiatan')
                        ->label('Nama Kegiatan')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi Kegiatan')
                        ->rows(4)
                        ->maxLength(1000)
                        ->placeholder('Contoh: Latihan pramuka, kegiatan seni tari, olahraga rutin, dsb.'),
                ])
                ->columns(2),
        ]);
    }

    // 📋 Table List
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(40)
                    ->wrap(),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn () => auth()->user()->isYayasan())
                    ->badge()
                    ->color(fn (string $state) => match (strtolower($state)) {
                        'sd' => 'info',
                        'madin' => 'success',
                        'smp' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('lembaga_id')
                    ->label('Filter Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn () => auth()->user()->isYayasan()),
            ])
            ->defaultSort('nama_kegiatan')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->isYayasan() || auth()->user()->isAdminLembaga()),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->isYayasan()),
            ]);
    }

    // 🧭 Pages CRUD
    public static function getPages(): array
    {
        return [
            'index'  => KegiatanKokurikulerResource\Pages\ListKegiatanKokurikulers::route('/'),
            'create' => KegiatanKokurikulerResource\Pages\CreateKegiatanKokurikuler::route('/create'),
            'edit'   => KegiatanKokurikulerResource\Pages\EditKegiatanKokurikuler::route('/{record}/edit'),
        ];
    }

    // 🧠 Auto lembaga_id saat admin lembaga create data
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
