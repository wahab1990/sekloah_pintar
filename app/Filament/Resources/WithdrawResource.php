<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WithdrawResource\Pages;
use App\Models\Withdraw;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WithdrawResource extends Resource
{
    protected static ?string $model = Withdraw::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-down';
    protected static ?string $navigationGroup = 'Manajemen Kantin';
    protected static ?string $modelLabel = 'Penarikan';
    protected static ?string $pluralModelLabel = 'Penarikan Saldo';
    protected static ?int $navigationSort = 16;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('siswa_id')
                ->relationship('siswa', 'nama')
                ->label('Siswa')
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    if ($state) {
                        $student = \App\Models\Siswa::find($state);
                        $set('saldo_sekarang', $student?->saldo_tabungan ?? 0);
                    }
                }),

            Forms\Components\Placeholder::make('saldo_sekarang')
                ->label('Saldo Saat Ini')
                ->content(fn($get) => 'Rp ' . number_format($get('saldo_sekarang') ?? 0, 0, ',', '.')),

            Forms\Components\TextInput::make('amount')
                ->label('Jumlah Penarikan')
                ->numeric()
                ->prefix('Rp')
                ->required()
                ->reactive()
                ->rule(function ($get) {
                    return function (string $attribute, $value, \Closure $fail) use ($get) {
                        $saldo = $get('saldo_sekarang') ?? 0;
                        if ($value > $saldo) {
                            $fail("Jumlah penarikan tidak boleh melebihi saldo (Rp " . number_format($saldo, 0, ',', '.') . ").");
                        }
                    };
                }),

            Forms\Components\Textarea::make('keterangan')->label('Keterangan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('siswa.nama')->label('Nama Siswa')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('amount')->label('Jumlah')->money('idr'),
            Tables\Columns\TextColumn::make('processor.name')->label('Diproses oleh'),
            Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWithdraws::route('/'),
            'create' => Pages\CreateWithdraw::route('/create'),
        ];
    }
}
