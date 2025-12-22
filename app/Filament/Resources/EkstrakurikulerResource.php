<?php

namespace App\Filament\Resources;

use App\Models\Ekstrakurikuler;
use App\Models\Guru;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;

class EkstrakurikulerResource extends Resource
{
    protected static ?string $model = Ekstrakurikuler::class;
    protected static ?string $navigationGroup = 'Kurikulum Merdeka';
    protected static ?string $navigationLabel = 'Ekstrakurikuler';
    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?int $navigationSort = 4;
public static function canViewAny(): bool
{
    return false;
}
    /** 🧾 Form Input Ekstrakurikuler */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Data Ekstrakurikuler')
                ->description('Lengkapi informasi kegiatan ekstrakurikuler dan pembina.')
                ->schema([
                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->visible(fn() => auth()->user()?->isYayasan())
                        ->required()
                        ->preload(),

                    Forms\Components\Select::make('guru_id')
                        ->label('Guru Pembina')
                        ->options(function () {
                            // Menampilkan guru sesuai lembaga aktif login
                            $lembagaId = auth()->user()?->lembaga_id;
                            return Guru::query()
                                ->when($lembagaId, fn($q) => $q->where('lembaga_id', $lembagaId))
                                ->orderBy('nama')
                                ->pluck('nama', 'id');
                        })
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Ekstrakurikuler')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Contoh: Pramuka, Tahfidz, Basket, English Club...'),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi / Keterangan')
                        ->rows(3)
                        ->placeholder('Tuliskan deskripsi kegiatan atau catatan pembina...'),
                ])
                ->columns(2),
        ]);
    }

    /** 📋 Tabel List Ekstrakurikuler */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Kegiatan')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru Pembina')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->sortable()
                    ->toggleable()
                    ->visible(fn() => auth()->user()?->isYayasan()),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->toggleable(),
            ])
            ->defaultSort('nama', 'asc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->emptyStateHeading('Belum ada data ekstrakurikuler')
            ->emptyStateDescription('Tambahkan kegiatan baru menggunakan tombol “Tambah Ekstrakurikuler”.');
    }

    /** 🗺️ Halaman CRUD */
    public static function getPages(): array
    {
        return [
            'index' => EkstrakurikulerResource\Pages\ListEkstrakurikulers::route('/'),
            'create' => EkstrakurikulerResource\Pages\CreateEkstrakurikuler::route('/create'),
            'edit' => EkstrakurikulerResource\Pages\EditEkstrakurikuler::route('/{record}/edit'),
        ];
    }

    /** 🔒 Hanya role tertentu bisa buat / hapus */
    public static function canCreate(): bool
    {
        return auth()->user()?->isYayasan() || auth()->user()?->isAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isYayasan() || auth()->user()?->isAdmin();
    }
}
