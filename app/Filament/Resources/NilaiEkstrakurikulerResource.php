<?php

namespace App\Filament\Resources;

use App\Models\NilaiEkstrakurikuler;
use App\Models\Ekstrakurikuler;
use App\Models\Siswa;
use App\Models\Lembaga;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;

class NilaiEkstrakurikulerResource extends Resource
{
    protected static ?string $model = NilaiEkstrakurikuler::class;
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Nilai Ekstrakurikuler';
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?int $navigationSort = 2;
public static function canViewAny(): bool
{
    return false;
}
    /** 📋 FORM INPUT NILAI EKSUL */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Data Penilaian Ekskul')
                ->description('Isi nilai kegiatan ekstrakurikuler siswa di bawah bimbingan guru pembina.')
                ->schema([
                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga')
                        ->relationship('lembaga', 'nama')
                        ->visible(fn() => auth()->user()?->isYayasan())
                        ->required()
                        ->preload(),

                    Forms\Components\Select::make('tahun_ajaran_id')
                        ->label('Tahun Ajaran')
                        ->options(TahunAjaran::orderByDesc('id')->pluck('nama', 'id'))
                        ->required(),

                    Forms\Components\Select::make('semester')
                        ->label('Semester')
                        ->options([
                            1 => 'Ganjil',
                            2 => 'Genap',
                        ])
                        ->default(1)
                        ->required(),

                    Forms\Components\Select::make('guru_id')
                        ->label('Guru Pembina')
                        ->relationship('guru', 'nama')
                        ->visible(fn() => auth()->user()?->isYayasan())
                        ->default(auth()->id())
                        ->preload(),

                    Forms\Components\Select::make('ekstrakurikuler_id')
                        ->label('Ekstrakurikuler')
                        ->options(
                            Ekstrakurikuler::query()
                                ->where('guru_id', auth()->id())
                                ->orWhere(fn($q) => auth()->user()?->isYayasan())
                                ->pluck('nama', 'id')
                        )
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('siswa_id')
                        ->label('Siswa')
                        ->options(function () {
                            $lembagaId = auth()->user()?->lembaga_id;
                            return Siswa::query()
                                ->when($lembagaId, fn($q) => $q->where('lembaga_id', $lembagaId))
                                ->orderBy('nama')
                                ->pluck('nama', 'id');
                        })
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('nilai')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->label('Nilai (0–100)')
                        ->reactive()
                        ->afterStateUpdated(fn($set, $state) => $set('predikat', self::autoPredikat($state))),

                    Forms\Components\TextInput::make('predikat')
                        ->label('Predikat')
                        ->maxLength(2)
                        ->placeholder('A/B/C/D'),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi')
                        ->rows(3)
                        ->placeholder('Tuliskan deskripsi hasil kegiatan ekskul siswa...'),
                ])
                ->columns(2),
        ]);
    }

    /** 📊 TABEL NILAI EKSUL */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                // Guru hanya melihat nilai ekskul yang dia bina
                if (auth()->user()?->isGuru()) {
                    $query->where('guru_id', auth()->id());
                }
            })
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('ekskul.nama')
                    ->label('Kegiatan Ekstrakurikuler')
                    ->getStateUsing(fn($record) => $record->ekskul->nama ?? '-'),

                Tables\Columns\TextColumn::make('nilai')
                    ->label('Nilai')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('predikat')
                    ->label('Predikat')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(40),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran'),

                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->formatStateUsing(fn($state) => $state == 1 ? 'Ganjil' : 'Genap'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()->label('Edit'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    /** 🧩 PAGES */
    public static function getPages(): array
    {
        return [
            'index' => NilaiEkstrakurikulerResource\Pages\ListNilaiEkstrakurikulers::route('/'),
            'create' => NilaiEkstrakurikulerResource\Pages\CreateNilaiEkstrakurikuler::route('/create'),
            'edit' => NilaiEkstrakurikulerResource\Pages\EditNilaiEkstrakurikuler::route('/{record}/edit'),
        ];
    }

    /** 🔠 Predikat Otomatis */
    public static function autoPredikat(?int $nilai): ?string
    {
        if (is_null($nilai)) return null;

        return match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 80 => 'B',
            $nilai >= 70 => 'C',
            default      => 'D',
        };
    }
}
