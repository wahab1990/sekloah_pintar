<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TahfidzSetoranResource\Pages;
use App\Models\Siswa;
use App\Models\TahfidzSetoran;
use App\Models\TahfidzTarget;
use App\Models\TahunAjaran;
use App\Models\Lembaga;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TahfidzSetoranResource extends Resource
{
    protected static ?string $model = TahfidzSetoran::class;

    protected static ?string $navigationIcon  = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Tahfidz & Pembinaan';
    protected static ?string $navigationLabel = 'Setoran Tahfidz';
    protected static ?int $navigationSort = 31;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga Tahfidz')
                ->options(
                    Lembaga::where('jenis', 'tahfidz')
                        ->orderBy('nama')
                        ->pluck('nama', 'id')
                )
                ->required()
                ->searchable()
                ->reactive(),

            Forms\Components\Select::make('siswa_id')
                ->label('Santri')
                ->options(fn (callable $get) =>
                    Siswa::where('lembaga_id', $get('lembaga_id'))
                        ->orderBy('nama')
                        ->pluck('nama', 'id')
                )
                ->searchable()
                ->required(),

            Forms\Components\Select::make('guru_id')
                ->label('Guru Tahfidz')
                ->relationship('guru', 'nama')
                ->searchable()
                ->required(),

            Forms\Components\DatePicker::make('tanggal')
                ->label('Tanggal Setoran')
                ->default(today())
                ->required(),

            Forms\Components\TextInput::make('surat')
                ->label('Nama Surat')
                ->placeholder('Contoh: Al-Mulk')
                ->columnSpanFull()
                ->required(),

            Forms\Components\Grid::make(3)->schema([
                Forms\Components\TextInput::make('ayat_mulai')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->label('Ayat Mulai'),

                Forms\Components\TextInput::make('ayat_selesai')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->label('Ayat Selesai'),

                Forms\Components\TextInput::make('jumlah_ayat')
                    ->numeric()
                    ->minValue(1)
                    ->nullable()
                    ->label('Jumlah Ayat')
                    ->hint('Jika kosong otomatis dihitung'),
            ])
            ->afterStateUpdated(function ($get, $set) {
                if ($get('ayat_mulai') && $get('ayat_selesai')) {
                    $set('jumlah_ayat', max(1, $get('ayat_selesai') - $get('ayat_mulai') + 1));
                }
            }),

            Forms\Components\Select::make('jenis')
                ->label('Jenis Setoran')
                ->options([
                    'baru'     => 'Hafalan Baru',
                    'murojaah' => 'Muroja’ah',
                ])
                ->default('baru')
                ->required(),

            Forms\Components\TextInput::make('nilai')
                ->label('Nilai (0-100)')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->nullable(),

            Forms\Components\Textarea::make('catatan')
                ->label('Catatan Guru')
                ->rows(3)
                ->columnSpanFull()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Santri')
                    ->searchable(),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Guru')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('surat')
                    ->label('Surat')
                    ->searchable(),

                Tables\Columns\TextColumn::make('range_ayat')
                    ->label('Ayat'),

                Tables\Columns\BadgeColumn::make('jenis')
                    ->label('Jenis')
                    ->colors([
                        'success' => 'baru',
                        'info'    => 'murojaah',
                    ]),

                Tables\Columns\TextColumn::make('nilai')
                    ->label('Nilai')
                    ->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function afterSave(Model $record): void
    {
        $target = TahfidzTarget::where('siswa_id', $record->siswa_id)
            ->where('tahun_ajaran_id', $record->tahun_ajaran_id)
            ->first();

        if (!$target) {
            return;
        }

        // Tambah progress ayat ke total target
        $target->total_setoran++;
        $target->total_ayat += ($record->jumlah_ayat ?? 0);

        // Hitung progress juz (Asumsi 1 juz = 20 halaman = 20x15 ayat≈300 ayat)
        $target->progress_juz = round($target->total_ayat / 300, 2);

        if ($target->progress_juz >= $target->target_juz) {
            $target->status = 'tercapai';

            Notification::make()
                ->title('Target Tahfidz Tercapai!')
                ->success()
                ->body('Alhamdulillah, santri telah mencapai target tahfidz.')
                ->send();
        }

        $target->save();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTahfidzSetorans::route('/'),
            'create' => Pages\CreateTahfidzSetoran::route('/create'),
            'edit' => Pages\EditTahfidzSetoran::route('/{record}/edit'),
        ];
    }
}
