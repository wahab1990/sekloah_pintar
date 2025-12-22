<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CanteenStaffResource\Pages;
use App\Filament\Resources\CanteenStaffResource\RelationManagers;
use App\Models\CanteenStaff;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CanteenStaffResource extends Resource
{
    protected static ?string $model = CanteenStaff::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Manajemen Kantin';
    protected static ?string $modelLabel = 'Staf Kantin';
    protected static ?string $pluralModelLabel = 'Daftar Staf Kantin';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('canteen_id')
                ->relationship('canteen', 'nama')
                ->label('Kantin')
                ->required(),

            Forms\Components\TextInput::make('nama_staf')
                ->label('Nama Staf')
                ->required(),

            Forms\Components\TextInput::make('email')
                ->email()
                ->unique(ignoreRecord: true)
                ->required(),

            Forms\Components\TextInput::make('password')
                ->label('Password')
                ->password()
                ->revealable() // tampilkan/hidden password
                ->dehydrateStateUsing(fn($state) => filled($state) ? bcrypt($state) : null)
                ->required(fn(string $context): bool => $context === 'create')
                ->dehydrated(fn($state): bool => filled($state))
                ->maxLength(255),


            Forms\Components\TextInput::make('telepon')->label('No. Telepon'),

            Forms\Components\Select::make('jabatan')
                ->label('Jabatan')
                ->options([
                    'manager' => 'Manajer',
                    'kasir'   => 'Kasir',
                ])
                ->required(),

            Forms\Components\FileUpload::make('foto')
                ->image()
                ->directory('canteen_staff')
                ->label('Foto'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('canteen.nama')->label('Kantin'),
            Tables\Columns\TextColumn::make('nama_staf')->label('Nama Staf')->searchable(),
            Tables\Columns\TextColumn::make('email')->label('Email'),
            Tables\Columns\TextColumn::make('telepon')->label('Telepon'),
            Tables\Columns\BadgeColumn::make('jabatan')
                ->label('Jabatan')
                ->colors([
                    'success' => 'manager',
                    'warning' => 'kasir',
                ]),
            Tables\Columns\ImageColumn::make('foto')->label('Foto'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCanteenStaff::route('/'),
            'create' => Pages\CreateCanteenStaff::route('/create'),
            'edit' => Pages\EditCanteenStaff::route('/{record}/edit'),
        ];
    }
}
