<?php

namespace App\Filament\Resources;

use App\Models\Asrama;
use App\Models\Guru;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Filament\Resources\AsramaResource\Pages;

class AsramaResource extends Resource
{
    protected static ?string $model = Asrama::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Asrama / Rayon';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Informasi Asrama')
                ->schema([

                    // ✅ Lembaga (Yayasan bisa pilih, Lembaga auto)
                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->required()
                        ->visible(fn() => auth()->user()->isYayasan())
                        ->default(fn() => auth()->user()->isAdminLembaga() ? auth()->user()->lembaga_id : null),

                    Forms\Components\Hidden::make('lembaga_id')
                        ->default(fn() => auth()->user()->isAdminLembaga() ? auth()->user()->lembaga_id : null)
                        ->visible(fn() => auth()->user()->isAdminLembaga()),

                    Forms\Components\TextInput::make('nama_asrama')
                        ->label('Nama Asrama / Rayon')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Contoh: Asrama Umar / Rayon 1'),

                    // ✅ Pembina Asrama (Filtered Guru)
                    Forms\Components\Select::make('pembina_id')
                        ->label('Pembina Asrama')
                        ->relationship('pembina', 'nama')
                        ->searchable()
                        ->preload()
                        ->options(fn() => Guru::query()
                            ->where(function($q){
                                $q->where('is_guru_ekskul', true)
                                  ->orWhere('jenis_tugas', 'guru_nonformal')
                                  ->orWhereNotNull('jabatan');
                            })
                            ->orderBy('nama')
                            ->pluck('nama', 'id')
                        )
                        ->required()
                        ->helperText('Pembina Asrama = Guru Non-Formal, Pembina Ekskul, atau Pejabat Sekolah.'),

                    Forms\Components\TextInput::make('kapasitas')
                        ->label('Kapasitas Maksimal (Santri)')
                        ->numeric()
                        ->minValue(1)
                        ->placeholder('Contoh: 30')
                        ->helperText('Jumlah maksimal santri dalam asrama'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Keterangan Tambahan')
                ->schema([
                    Forms\Components\Textarea::make('catatan')
                        ->label('Catatan / Informasi Tambahan')
                        ->rows(3)
                        ->placeholder('Opsional'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\BadgeColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn() => auth()->user()->isYayasan())
                    ->color('info')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_asrama')
                    ->label('Asrama / Rayon')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('pembina.nama')
                    ->label('Pembina')
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->color('success'),

                // ✅ Jumlah Santri Otomatis
                Tables\Columns\BadgeColumn::make('siswas_count')
                    ->counts('siswas')
                    ->label('Jumlah Santri')
                    ->sortable()
                    ->color(fn($state) => $state >= 40 ? 'success' : ($state >= 20 ? 'warning' : 'danger')),

                Tables\Columns\BadgeColumn::make('kapasitas')
                    ->label('Kapasitas')
                    ->sortable()
                    ->colors([
                        'danger' => fn($state) => $state < 20,
                        'warning' => fn($state) => $state >= 20 && $state < 40,
                        'success' => fn($state) => $state >= 40,
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->label('Filter Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn() => auth()->user()->isYayasan()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn() => auth()->user()->isYayasan()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAsramas::route('/'),
            'create' => Pages\CreateAsrama::route('/create'),
            'edit' => Pages\EditAsrama::route('/{record}/edit'),
        ];
    }

    protected static function booted()
    {
        static::creating(function ($record) {
            if (auth()->user()->isAdminLembaga()) {
                $record->lembaga_id = auth()->user()->lembaga_id;
            }
        });
    }
}
