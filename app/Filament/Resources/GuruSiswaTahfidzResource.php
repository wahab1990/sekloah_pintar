<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GuruSiswaTahfidzResource\Pages;
use App\Models\GuruSiswaTahfidz;
use App\Models\Guru;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class GuruSiswaTahfidzResource extends Resource
{
    protected static ?string $model = GuruSiswaTahfidz::class;

    protected static ?string $navigationIcon  = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Tahfidz & Pembinaan';
    protected static ?string $navigationLabel = 'Guru & Santri Binaan Tahfidz';
    protected static ?int $navigationSort     = 29;
    public static function getPluralModelLabel(): string
    {
        return 'Guru & Santri Tahfidz';
    }

    public static function getModelLabel(): string
    {
        return 'Pembinaan Tahfidz';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pembinaan Tahfidz')
                    ->description('Pilih guru tahfidz dan tambahkan daftar santri binaan.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        // Guru dropdown
                        Forms\Components\Select::make('guru_id')
                            ->label('Guru Tahfidz')
                            ->options(
                                Guru::query()
                                    ->where('is_guru_tahfidz', true)
                                    ->when(auth()->user()?->isAdminLembaga(), function ($q) {
                                        $q->where('lembaga_id', auth()->user()->lembaga_id);
                                    })
                                    ->orderBy('nama')
                                    ->pluck('nama', 'id')
                            )
                            ->searchable()
                            ->columnSpanFull()
                            ->required(),

                        // Repeater input banyak santri
                        Forms\Components\Repeater::make('santri_mapping')
                            ->label('Daftar Santri Binaan')
                            ->defaultItems(1)
                            ->schema([
                                Forms\Components\Select::make('siswa_id')
                                    ->label('Santri')
                                    ->options(
                                        Siswa::query()
                                            ->when(auth()->user()?->isAdminLembaga(), function ($q) {
                                                $q->where('lembaga_id', auth()->user()->lembaga_id);
                                            })
                                            ->orderBy('nama')
                                            ->pluck('nama', 'id')
                                    )
                                    ->searchable()

                                    ->required(),

                                // Forms\Components\Textarea::make('keterangan')
                                //     ->label('Catatan / Keterangan')
                                //     ->rows(2),
                            ])
                            ->columnSpanFull()
                            ->addActionLabel('Tambah Santri'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru Tahfidz')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Santri Binaan')
                    ->sortable()
                    ->searchable()
                    ->badge(),

                // Tables\Columns\TextColumn::make('keterangan')
                //     ->label('Catatan')
                //     ->limit(40)
                //     ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->filters([])
            ->actions([
                Tables\Actions\DeleteAction::make()->label('Hapus')
                    ->icon('heroicon-o-trash'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->label('Hapus Terpilih'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageGuruSiswaTahfidz::route('/'),
        ];
    }
}
