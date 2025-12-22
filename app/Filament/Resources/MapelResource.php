<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MapelResource\Pages;
use App\Models\Mapel;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class MapelResource extends Resource
{
    protected static ?string $model = Mapel::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Mata Pelajaran';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isYayasan() || $user->isAdminLembaga());
    }

    /** ✨ FORM INPUT */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Mata Pelajaran')
                ->schema([

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->required()
                        ->searchable()
                        ->visible(fn() => auth()->user()->isYayasan())
                        ->default(fn() => auth()->user()?->isAdminLembaga() ? auth()->user()->lembaga_id : null)
                        ->disabled(fn() => auth()->user()?->isAdminLembaga()),

                    Forms\Components\TextInput::make('kode_mapel')
                        ->label('Kode Mapel')
                        ->maxLength(20)
                        ->helperText('Jika kosong, sistem akan otomatis membuat.')
                        ->unique(ignoreRecord: true)
                        ->nullable(),

                    Forms\Components\TextInput::make('nama_mapel')
                        ->label('Nama Mata Pelajaran')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\Select::make('guru_id')
                        ->label('Guru Pengampu')
                        ->relationship('guru', 'nama')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('kelas')
                        ->label('Kelas Pengampu')
                        ->multiple()
                        ->relationship('kelas', 'nama_kelas')
                        ->preload()
                        ->searchable()
                        ->required()
                        ->helperText('Mapel ini diampu pada beberapa kelas.'),

                ])
                ->columns(2),
        ]);
    }

    /** 📋 TABLE LIST */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_mapel')
                    ->label('Kode')
                    ->sortable()
                    ->alignCenter()
                    ->copyable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_mapel')
                    ->label('Nama Mapel')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru Pengampu')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->kelas->pluck('nama_kelas')->implode(', ')
                    )
                    ->placeholder('-'),

                Tables\Columns\BadgeColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()->isYayasan()),
            ])
            ->filters([
                SelectFilter::make('lembaga_id')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn() => auth()->user()->isYayasan()),
            ])
            ->defaultSort('nama_mapel', 'asc')
            ->actions([
                Tables\Actions\ViewAction::make('Detail'),
                Tables\Actions\EditAction::make()->label('Ubah'),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn() => auth()->user()?->isYayasan())
                    ->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn() => auth()->user()?->isYayasan()),
            ]);
    }

    /** ROUTES CRUD */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMapels::route('/'),
            'create' => Pages\CreateMapel::route('/create'),
            'edit'   => Pages\EditMapel::route('/{record}/edit'),
        ];
    }

    /** 🔄 Auto generate lembaga_id dan kode_mapel */
    protected static function booted()
    {
        static::saving(function ($mapel) {
            if (auth()->user()?->isAdminLembaga() && empty($mapel->lembaga_id)) {
                $mapel->lembaga_id = auth()->user()->lembaga_id;
            }

            if (empty($mapel->kode_mapel)) {
                $lastId = Mapel::max('id') + 1;
                $mapel->kode_mapel = 'MP-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
