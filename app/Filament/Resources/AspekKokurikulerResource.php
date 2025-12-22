<?php

namespace App\Filament\Resources;

use App\Models\AspekKokurikuler;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;

class AspekKokurikulerResource extends Resource
{
    protected static ?string $model = AspekKokurikuler::class;
    protected static ?string $navigationGroup = 'Kurikulum Merdeka';
    protected static ?string $navigationLabel = 'Aspek Ko-Kurikuler';
    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';
    protected static ?string $slug = 'aspek-ko-kurikuler';
    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
{
    return false;
}
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Aspek Ko-Kurikuler')
                ->description('Isi detail aspek yang akan dinilai dalam kegiatan ko-kurikuler.')
                ->schema([

                    // 🏫 Lembaga (Yayasan Only)
                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->visible(fn() => auth()->user()?->isYayasan())
                        ->required(fn() => auth()->user()?->isYayasan())
                        ->placeholder('Pilih lembaga...'),

                    // 📘 Kegiatan Ko-Kurikuler
                    Forms\Components\Select::make('kegiatan_kokurikuler_id')
                        ->label('Kegiatan Ko-Kurikuler')
                        ->relationship('kegiatanKokurikuler', 'nama_kegiatan')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->placeholder('Pilih kegiatan...'),

                    // 📅 Semester
                    Forms\Components\Select::make('semester')
                        ->label('Semester')
                        ->options([
                            'Ganjil' => 'Ganjil',
                            'Genap'  => 'Genap',
                        ])
                        ->required()
                        ->native(false),

                    // 🧩 Nama Aspek
                    Forms\Components\TextInput::make('nama_aspek')
                        ->label('Nama Aspek')
                        ->prefixIcon('heroicon-o-bookmark')
                        ->required()
                        ->maxLength(150)
                        ->placeholder('Contoh: Kerjasama, Tanggung Jawab, Disiplin'),

                    // 📝 Deskripsi
                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi Aspek')
                        ->rows(3)
                        ->autosize()
                        ->placeholder('Masukkan uraian singkat mengenai aspek yang dinilai...')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_aspek')
                    ->label('Nama Aspek')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('kegiatanKokurikuler.nama_kegiatan')
                    ->label('Kegiatan')
                    ->sortable()
                    ->toggleable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->badge()
                    ->color(fn($state) => $state === 'Ganjil' ? 'info' : 'success'),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()?->isYayasan())
                    ->toggleable(),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->wrap(),
            ])
            ->defaultSort('nama_aspek', 'asc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()->tooltip('Edit Aspek'),
                Tables\Actions\DeleteAction::make()->tooltip('Hapus Aspek'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => AspekKokurikulerResource\Pages\ListAspekKokurikulers::route('/'),
            'create' => AspekKokurikulerResource\Pages\CreateAspekKokurikuler::route('/create'),
            'edit'   => AspekKokurikulerResource\Pages\EditAspekKokurikuler::route('/{record}/edit'),
        ];
    }
}
