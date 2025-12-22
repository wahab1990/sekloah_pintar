<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CatatanWaliResource\Pages;
use App\Models\CatatanWali;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class CatatanWaliResource extends Resource
{
    protected static ?string $model = CatatanWali::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Catatan Wali Kelas';
    protected static ?string $slug = 'catatan-wali-kelas';
protected static ?int $navigationSort = 3;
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
                ->reactive(), // supaya siswa berubah otomatis

            // 🔹 Pilih Siswa sesuai lembaga
            Forms\Components\Select::make('siswa_id')
                ->label('Siswa (sesuai lembaga)')
                ->options(function (callable $get) {
                    $lembagaId = $get('lembaga_id');
                    if (!$lembagaId) return [];
                    
                    return \App\Models\Siswa::where('lembaga_id', $lembagaId)
                        ->with('kelas')
                        ->get()
                        ->mapWithKeys(fn($s) => [
                            $s->id => "{$s->nama}" . ($s->kelas ? " ({$s->kelas->nama_kelas})" : ''),
                        ]);
                })
                
                ->required()
                ->helperText('Menampilkan siswa hanya dari lembaga yang dipilih.'),
        ]),

        // 🔹 Tahun Ajaran (dengan semester gabung)
        Forms\Components\Select::make('tahun_ajaran_id')
            ->label('Tahun Ajaran (termasuk Semester)')
            ->options(function () {
                return \App\Models\TahunAjaran::orderByDesc('id')->get()
                    ->mapWithKeys(fn($t) => [
                        $t->id => "{$t->nama} - " . ucfirst($t->semester),
                    ]);
            })
            
            ->required()
            ->helperText('Semester otomatis diambil dari tabel Tahun Ajaran.'),

        // 🔹 Catatan Wali
        Forms\Components\Textarea::make('catatan')
            ->label('Catatan Wali Kelas')
            ->rows(6)
            ->required()
            ->placeholder('Masukkan catatan umum atau perkembangan siswa...'),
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

                Tables\Columns\BadgeColumn::make('semester')
                    ->label('Semester')
                    ->colors([
                        'primary' => 'ganjil',
                        'success' => 'genap',
                    ])
                    ->formatStateUsing(fn($state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('catatan')
                    ->limit(60)
                    ->wrap()
                    ->label('Catatan'),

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

                Tables\Filters\SelectFilter::make('semester')
                    ->label('Semester')
                    ->options([
                        'ganjil' => 'Ganjil',
                        'genap'  => 'Genap',
                    ]),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCatatanWalis::route('/'),
            'create' => Pages\CreateCatatanWali::route('/create'),
            'edit' => Pages\EditCatatanWali::route('/{record}/edit'),
        ];
    }
}
