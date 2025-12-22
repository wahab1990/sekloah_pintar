<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DeskripsiKokurikulerResource\Pages;
use App\Models\DeskripsiKokurikuler;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class DeskripsiKokurikulerResource extends Resource
{
    protected static ?string $model = DeskripsiKokurikuler::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Deskripsi Ko-Kurikuler';
    protected static ?string $slug = 'deskripsi-ko-kurikuler';
    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
    {
        return false;
    }
    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Grid::make(2)->schema([

                // 🔹 Pilih Lembaga
                Forms\Components\Select::make('lembaga_id')
                    ->label('Lembaga')
                    ->relationship('lembaga', 'nama')

                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn(callable $set) => $set('siswa_id', null)),

                // 🔹 Pilih Siswa (otomatis filter sesuai lembaga)
                Forms\Components\Select::make('siswa_id')
                    ->label('Siswa (Sesuai Lembaga)')
                    ->options(function (callable $get) {
                        $lembagaId = $get('lembaga_id');
                        if (!$lembagaId) return [];

                        return \App\Models\Siswa::where('lembaga_id', $lembagaId)
                            ->with('kelas')
                            ->orderBy('nama')
                            ->get()
                            ->mapWithKeys(fn($s) => [
                                $s->id => "{$s->nama}" . ($s->kelas ? " ({$s->kelas->nama_kelas})" : ''),
                            ]);
                    })
                    ->searchable()
                    ->required()
                    ->helperText('Menampilkan siswa berdasarkan lembaga yang dipilih.'),
            ]),

            // 🔹 Tahun Ajaran (gabung nama + semester)
            Forms\Components\Select::make('tahun_ajaran_id')
                ->label('Tahun Ajaran (termasuk Semester)')
                ->options(function () {
                    return \App\Models\TahunAjaran::orderByDesc('id')
                        ->get()
                        ->mapWithKeys(fn($t) => [
                            $t->id => "{$t->nama} - " . ucfirst($t->semester),
                        ]);
                })

                ->required()
                ->helperText('Semester otomatis diambil dari tabel Tahun Ajaran.'),

            // 🔹 Deskripsi Kegiatan
            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi Kegiatan Ko-Kurikuler')
                ->rows(6)
                ->required()
                ->placeholder('Tuliskan deskripsi singkat kegiatan ko-kurikuler siswa...'),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Siswa')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun Ajaran')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('tahunAjaran.semester')
                    ->label('Semester')
                    ->colors([
                        'primary' => 'ganjil',
                        'success' => 'genap',
                    ])
                    ->formatStateUsing(fn($state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->wrap(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lembaga_id')
                    ->label('Lembaga')
                    ->relationship('lembaga', 'nama'),

                Tables\Filters\SelectFilter::make('tahun_ajaran_id')
                    ->label('Tahun Ajaran')
                    ->relationship('tahunAjaran', 'nama'),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDeskripsiKokurikulers::route('/'),
            'create' => Pages\CreateDeskripsiKokurikuler::route('/create'),
            'edit' => Pages\EditDeskripsiKokurikuler::route('/{record}/edit'),
        ];
    }
}
