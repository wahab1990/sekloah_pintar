<?php

namespace App\Filament\Resources;

use App\Models\Lembaga;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class LembagaResource extends Resource
{
    protected static ?string $model = Lembaga::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Lembaga';
    protected static ?int $navigationSort = 2;

    // 🔐 Akses hanya yayasan & admin lembaga
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isYayasan() || $user->isAdminLembaga());
    }

    // 🧩 Form input
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Lembaga')
                ->description('Isi informasi dasar lembaga / sekolah di bawah yayasan.')
                ->schema([
                    Forms\Components\Hidden::make('yayasan_id')
                        ->default(1)
                        ->required(),

                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Lembaga')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\Select::make('jenis')
                        ->label('Jenis Lembaga')
                        ->options([
                            'tk'    => 'TK/RA',
                            'sd'    => 'SD/MI',
                            'smp'   => 'SMP/MTs',
                            'sma'   => 'SMA/SMK/MA',
                            'tahfidz'   => 'TAHFIDZ',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('kepala')
                        ->label('Kepala Sekolah')
                        ->placeholder('contoh: Ahmad Zain, S.Pd'),

                    Forms\Components\TextInput::make('nip_kepala')
                        ->label('NIP Kepala')
                        ->maxLength(30),

                    Forms\Components\FileUpload::make('logo')
                        ->label('Logo Lembaga')
                        ->image()
                        ->imageEditor()
                        ->directory('logo')
                        ->maxSize(2048)
                        ->helperText('Ukuran maks. 2 MB'),

                    Forms\Components\FileUpload::make('ttd_kepala')
                        ->label('Tanda Tangan Kepala')
                        ->directory('ttd')
                        ->image()
                        ->imageEditor()
                        ->downloadable()
                        ->maxSize(2048),

                    Forms\Components\ColorPicker::make('warna_tema')
                        ->label('Warna Tema')
                        ->default('#3b82f6'),
                ])
                ->columns(2),
        ]);
    }

    // 📋 Tabel daftar lembaga
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->size(45)
                    ->circular(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Lembaga')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\BadgeColumn::make('jenis')
                    ->label('Jenis')
                    ->sortable()
                    ->colors([
                        'info'    => 'sd',
                        'primary' => 'smp',
                        'warning' => 'sma',
                        'success' => 'tahfidz',
                    ])
                    ->formatStateUsing(fn(string $state) => match ($state) {
                        'sd'    => 'SD',
                        'smp'   => 'SMP',
                        'sma'   => 'SMA',
                        'tahfidz'   => 'TAHFIDZ',
                        default => strtoupper($state),
                    }),

                Tables\Columns\TextColumn::make('kepala')
                    ->label('Kepala Sekolah')
                    ->searchable(),

                Tables\Columns\ColorColumn::make('warna_tema')
                    ->label('Tema')
                    ->alignCenter(),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('jenis')
                    ->label('Filter Jenis')
                    ->options([
                        'sd'    => 'SD',
                        'smp'   => 'SMP',
                        'sma'   => 'SMA',
                        'tahfidz'   => 'TAHFIDZ',
                    ]),
            ])
            ->defaultSort('nama')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn() => auth()->user()->isYayasan()),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn() => auth()->user()->isYayasan()),
            ]);
    }


    // 🧭 Rute halaman CRUD
    public static function getPages(): array
    {
        return [
            'index'  => LembagaResource\Pages\ListLembagas::route('/'),
            'create' => LembagaResource\Pages\CreateLembaga::route('/create'),
            'edit'   => LembagaResource\Pages\EditLembaga::route('/{record}/edit'),
        ];
    }
}
