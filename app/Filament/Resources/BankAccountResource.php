<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BankAccountResource\Pages;
use App\Models\BankAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BankAccountResource extends Resource
{
    protected static ?string $model = BankAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Rekening Bank';
    protected static ?int $navigationSort = 3;

    /** 🔐 MENU hanya muncul jika user Yayasan atau Admin Lembaga */
    public static function canViewAny(): bool
    {
        $user = auth()->user();
        return $user && ($user->isYayasan() || $user->isAdminLembaga());
    }

    /** ✨ FORM INPUT */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Rekening')
                ->schema([

                    Forms\Components\Select::make('lembaga_id')
                        ->label('Lembaga / Sekolah')
                        ->relationship('lembaga', 'nama')
                        ->searchable()
                        ->visible(fn () => auth()->user()->isYayasan())
                        ->default(fn () =>
                            auth()->user()->isAdminLembaga()
                                ? auth()->user()->lembaga_id
                                : null
                        )
                        ->disabled(fn () => auth()->user()->isAdminLembaga()),

                    Forms\Components\TextInput::make('bank_name')
                        ->label('Nama Bank')
                        ->required(),

                    Forms\Components\TextInput::make('bank_code')
                        ->label('Kode Bank (opsional)')
                        ->maxLength(10),

                    Forms\Components\TextInput::make('account_number')
                        ->label('Nomor Rekening')
                        ->required(),

                    Forms\Components\TextInput::make('account_name')
                        ->label('Nama Pemilik Rekening')
                        ->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Status & Catatan')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true),

                    Forms\Components\TextInput::make('keterangan')
                        ->label('Catatan (opsional)')
                        ->maxLength(255),
                ])
                ->columns(2),
        ]);
    }

    /** 📋 TABEL LIST */
    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {

                $user = auth()->user();

                /** Yayasan → lihat semua */
                if ($user->isYayasan()) {
                    return $query;
                }

                /** Admin Lembaga → hanya rekening lembaganya */
                if ($user->isAdminLembaga()) {
                    return $query->where('lembaga_id', $user->lembaga_id);
                }

                return $query;
            })

            ->columns([
                Tables\Columns\TextColumn::make('bank_name')
                    ->label('Bank')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('account_number')
                    ->label('Rekening')
                    ->copyable()
                    ->copyMessage('Nomor rekening disalin')
                    ->searchable(),

                Tables\Columns\TextColumn::make('account_name')
                    ->label('Atas Nama'),

                Tables\Columns\BadgeColumn::make('is_active')
                    ->label('Status')
                    ->colors([
                        'success' => fn ($state) => $state == true,
                        'danger'  => fn ($state) => $state == false,
                    ])
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif'),

                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->visible(fn () => auth()->user()->isYayasan()),
            ])

            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah'),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->visible(fn () => auth()->user()->isYayasan()), // hanya yayasan boleh hapus
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->isYayasan()),
            ]);
    }

    /** ROUTES CRUD */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBankAccounts::route('/'),
            'create' => Pages\CreateBankAccount::route('/create'),
            'edit'   => Pages\EditBankAccount::route('/{record}/edit'),
        ];
    }

    /** 🔄 Auto assign lembaga_id untuk Admin Lembaga */
    protected static function booted()
    {
        static::saving(function ($record) {

            $user = auth()->user();

            if ($user->isAdminLembaga()) {
                $record->lembaga_id = $user->lembaga_id;
            }
        });
    }
}
