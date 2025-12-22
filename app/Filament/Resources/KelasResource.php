<?php

namespace App\Filament\Resources;

use App\Models\Kelas;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class KelasResource extends Resource
{
    protected static ?string $model = Kelas::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Kelas';
    protected static ?int $navigationSort = 4;

    // 🔐 Role access
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isYayasan() || $user->isAdminLembaga());
    }

    // 🧩 Form Definition
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Kelas')
                ->schema([
                    Forms\Components\Select::make('lembaga_id')
                        ->relationship('lembaga', 'nama')
                        ->label('Lembaga')
                        ->visible(fn () => auth()->user()->isYayasan())
                        ->required(),

                    Forms\Components\TextInput::make('nama_kelas')
                        ->label('Nama Kelas')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('contoh: Kelas 1A / VII A'),

                    Forms\Components\Select::make('guru_id')
                        ->relationship('guru', 'nama')
                        ->label('Wali Kelas')
                        ->searchable()
                        ->preload()
                        ->helperText('Pilih guru yang menjadi wali kelas ini'),
                ])->columns(2),
        ]);
    }

    // 📋 Table Definition
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kelas')
                    ->label('Nama Kelas')
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Wali Kelas')
                    ->sortable()
                    ->searchable()
                    ->placeholder('-')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn () => auth()->user()->isYayasan())
                    ->badge()
                    ->color(fn (string $state) => match (strtolower($state)) {
                        'sd' => 'info',
                        'madin' => 'success',
                        'smp' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('lembaga_id')
                    ->label('Filter Lembaga')
                    ->relationship('lembaga', 'nama')
                    ->visible(fn () => auth()->user()->isYayasan()),
            ])
            ->defaultSort('nama_kelas', 'asc')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->isYayasan() || auth()->user()->isAdminLembaga()),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->isYayasan()),
            ]);
    }

    // 🧭 Page Routes
    public static function getPages(): array
    {
        return [
            'index'  => KelasResource\Pages\ListKelas::route('/'),
            'create' => KelasResource\Pages\CreateKelas::route('/create'),
            'edit'   => KelasResource\Pages\EditKelas::route('/{record}/edit'),
        ];
    }

    // 🧠 Auto assign lembaga_id untuk admin lembaga
    protected static function booted()
    {
        static::creating(function ($record) {
            $user = auth()->user();
            if ($user && $user->isAdminLembaga() && empty($record->lembaga_id)) {
                $record->lembaga_id = $user->lembaga_id;
            }
        });
    }
}
