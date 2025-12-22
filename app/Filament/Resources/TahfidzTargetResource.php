<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TahfidzTargetResource\Pages;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\TahfidzTarget;
use App\Models\TahunAjaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class TahfidzTargetResource extends Resource
{
    protected static ?string $model = TahfidzTarget::class;

    protected static ?string $navigationIcon  = 'heroicon-o-flag';
    protected static ?string $navigationGroup = 'Tahfidz & Pembinaan';
    protected static ?string $navigationLabel = 'Target Tahfidz';
    protected static ?int $navigationSort = 30;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga')
                ->placeholder('Pilih Lembaga Tahfidz')
                ->options(
                    Lembaga::where('jenis', 'tahfidz')
                        ->orderBy('nama')
                        ->pluck('nama', 'id')
                )
                ->required()
                ->reactive(),

            Forms\Components\Select::make('siswa_id')
                ->label('Santri')
                ->options(fn (callable $get) =>
                    Siswa::query()
                        ->when($get('lembaga_id'), fn ($q, $lembagaId) =>
                            $q->where('lembaga_id', $lembagaId)
                        )
                        ->orderBy('nama')
                        ->pluck('nama', 'id')
                )
                ->searchable()
                ->placeholder('Pilih Santri')
                ->required(),

            Forms\Components\Select::make('tahun_ajaran_id')
                ->label('Tahun Ajaran')
                ->default(fn () => TahunAjaran::where('aktif',1)->first()?->id)
                ->relationship('tahunAjaran', 'nama')
                ->required(),

            Forms\Components\TextInput::make('target_juz')
                ->label('Target Juz/Tahun')
                ->numeric()
                ->minValue(1)
                ->default(1)
                ->required(),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\DatePicker::make('mulai')
                    ->label('Mulai')
                    ->placeholder('Tanggal mulai'),

                Forms\Components\DatePicker::make('selesai')
                    ->label('Selesai')
                    ->placeholder('Tanggal selesai'),
            ]),

            Forms\Components\TextInput::make('progress_juz')
                ->label('Progress Saat Ini (Juz)')
                ->hint('Tidak boleh melebihi target.')
                ->numeric()
                ->minValue(0)
                ->step('0.01')
                ->default(0)
                ->reactive()
                ->afterStateUpdated(fn ($state, callable $get, callable $set) =>
                    $state > $get('target_juz')
                        ? $set('progress_juz', $get('target_juz'))
                        : null
                ),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'belum_mulai' => 'Belum Mulai',
                    'berjalan'    => 'Berjalan',
                    'tercapai'    => 'Tercapai',
                    'terlambat'   => 'Terlambat',
                ])
                ->default('berjalan')
                ->required(),

            Forms\Components\Textarea::make('catatan')
                ->label('Catatan Pembina')
                ->placeholder('Catatan tambahan progress santri')
                ->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([

            Tables\Columns\TextColumn::make('siswa.nama')
                ->label('Santri')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('lembaga.nama')
                ->label('Lembaga')
                ->badge(),

            Tables\Columns\TextColumn::make('tahunAjaran.nama')
                ->label('Tahun Ajaran')
                ->sortable(),

            Tables\Columns\TextColumn::make('progress_juz')
                ->label('Progress')
                ->formatStateUsing(fn ($state, $record) =>
                    number_format($state, 2) . " / {$record->target_juz} juz"
                )
                ->color(fn ($record) =>
                    $record->progress_juz >= $record->target_juz ? 'success' : 'warning'
                ),

            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'gray'    => 'belum_mulai',
                    'info'    => 'berjalan',
                    'success' => 'tercapai',
                    'danger'  => 'terlambat',
                ]),
        ])
        ->searchPlaceholder('Cari santri...')
        ->defaultSort('siswa.nama')
        ->actions([
            Tables\Actions\EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTahfidzTargets::route('/'),
            'create' => Pages\CreateTahfidzTarget::route('/create'),
            'edit' => Pages\EditTahfidzTarget::route('/{record}/edit'),
        ];
    }
}
