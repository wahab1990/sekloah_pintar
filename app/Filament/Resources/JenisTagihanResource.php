<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisTagihanResource\Pages;
use App\Models\JenisTagihan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class JenisTagihanResource extends Resource
{
    protected static ?string $model = JenisTagihan::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox-stack';
    protected static ?string $navigationGroup = 'Keuangan';
    protected static ?string $navigationLabel = 'Jenis Tagihan';
    protected static ?int $navigationSort = 1;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama')
                ->label('Nama Jenis Tagihan')
                ->placeholder('Contoh: SPP Bulanan')
                ->required()
                ->unique(ignoreRecord: true)
                ->columnSpan(1),

            Forms\Components\TextInput::make('nominal_default')
                ->label('Nominal Default')
                ->prefix('Rp')
                ->numeric()
                ->required()
                ->columnSpan(1),

            Forms\Components\Select::make('tipe')
                ->options([
                    'bulanan' => 'Bulanan (Tidak Bisa Dicicil)',
                    'angsuran' => 'Angsuran / Cicilan',
                ])
                ->required()
                ->reactive(),

            Forms\Components\TextInput::make('total_cicilan')
                ->numeric()
                ->visible(fn($get) => $get('tipe') === 'angsuran')
                ->required(fn($get) => $get('tipe') === 'angsuran'),

            Forms\Components\Placeholder::make('info')
                ->content('Tagihan bulanan wajib dibayar lunas setiap bulan')
                ->visible(fn($get) => $get('tipe') === 'bulanan'),


            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(2)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama')->searchable(),
            Tables\Columns\TextColumn::make('nominal_default')->money('IDR', true),
            Tables\Columns\BadgeColumn::make('tipe')
                ->colors(['success' => 'bebas', 'info' => 'cicilan']),
            Tables\Columns\TextColumn::make('total_cicilan')->label('Cicilan'),
        ])->defaultSort('nama');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJenisTagihans::route('/'),
            'create' => Pages\CreateJenisTagihan::route('/create'),
            'edit' => Pages\EditJenisTagihan::route('/{record}/edit'),
        ];
    }
}
