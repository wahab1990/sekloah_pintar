<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CatatanPelanggaranResource\Pages;
use App\Models\CatatanPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Helpers\Fonnte;
use Carbon\Carbon;

class CatatanPelanggaranResource extends Resource
{
    protected static ?string $model = CatatanPelanggaran::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationGroup = 'Akademik';
    protected static ?string $navigationLabel = 'Catatan Pelanggaran';
protected static ?int $navigationSort = 20;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('siswa_id')
                ->label('Siswa')
                ->relationship('siswa', 'nama')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Select::make('pelanggaran_id')
                ->label('Jenis Pelanggaran')
                ->options(Pelanggaran::pluck('nama_pelanggaran', 'id'))
                ->searchable()
                ->reactive()
                ->required()
                ->afterStateUpdated(function ($state, callable $set) {
                    if ($state) {
                        $set('poin', Pelanggaran::find($state)?->poin ?? 0);
                    }
                }),

            Forms\Components\TextInput::make('poin')
                ->label('Poin Pelanggaran')
                ->numeric()
                ->required()
                ->readonly(),

            Forms\Components\Textarea::make('catatan')
                ->label('Catatan Tambahan')
                ->rows(2),

            Forms\Components\FileUpload::make('bukti')
                ->label('Bukti Foto (opsional)')
                ->image()
                ->directory('bukti_pelanggaran'),

            Forms\Components\DateTimePicker::make('tanggal')
                ->label('Tanggal Pelanggaran')
                ->default(now())
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('siswa.nama')
                ->label('Siswa')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('pelanggaran.nama_pelanggaran')
                ->label('Pelanggaran')
                ->searchable(),

            Tables\Columns\BadgeColumn::make('poin')
                ->label('Poin')
                ->colors([
                    'warning' => fn ($state) => $state < 10,
                    'danger' => fn ($state) => $state >= 10,
                ]),

            Tables\Columns\TextColumn::make('tanggal')
                ->label('Tanggal')
                ->dateTime('d M Y H:i'),
        ])
        ->defaultSort('tanggal', 'desc')
        ->filters([])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make()->requiresConfirmation(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCatatanPelanggarans::route('/'),
            'create' => Pages\CreateCatatanPelanggaran::route('/create'),
            'edit' => Pages\EditCatatanPelanggaran::route('/{record}/edit'),
        ];
    }
}
