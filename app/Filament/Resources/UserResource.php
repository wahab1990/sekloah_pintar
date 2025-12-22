<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\Lembaga;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?string $navigationLabel = 'Pengguna';
    protected static ?string $pluralModelLabel = 'Pengguna';

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();
        return $user && in_array($user->role, [
            'yayasan',
            'admin_lembaga',
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Lengkap')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->unique(ignoreRecord: true)
                ->required(),

            Forms\Components\Select::make('role')
                ->label('Peran')
                ->options([
                    'yayasan'          => 'Super Admin Yayasan',
                    'admin_lembaga'    => 'Admin Lembaga',
                    'kepala_sekolah'   => 'Kepala Sekolah',
                    'operator_sekolah' => 'Operator Sekolah',
                    'waka_kurikulum'   => 'Waka Kurikulum',
                    'waka_kesiswaan'   => 'Waka Kesiswaan',
                    'bendahara'        => 'Bendahara',
                ])
                ->required()
                ->reactive(),

            Forms\Components\Select::make('lembaga_id')
                ->label('Lembaga')
                ->options(Lembaga::orderBy('nama')->pluck('nama', 'id'))
                ->searchable()
                ->visible(
                    fn(callable $get) =>
                    $get('role') !== 'yayasan'
                )
                ->required(
                    fn(callable $get) =>
                    $get('role') !== 'yayasan'
                ),

            Forms\Components\TextInput::make('password')
                ->label('Password Baru')
                ->password()
                ->maxLength(255)
                ->dehydrateStateUsing(
                    fn($state) =>
                    filled($state) ? Hash::make($state) : null
                )
                ->dehydrated(fn($state) => filled($state))
                ->required(fn($context) => $context === 'create'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                $user = auth()->user();

                if ($user->role === 'yayasan') {
                    return $query;
                }

                return $query->where('lembaga_id', $user->lembaga_id);
            })
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email'),
                Tables\Columns\BadgeColumn::make('role')
                    ->label('Role')
                    ->colors([
                        'primary' => 'yayasan',
                        'success' => 'admin_lembaga',
                        'warning' => 'kepala_sekolah',
                        'info'    => 'operator_sekolah',
                        'danger'  => 'bendahara',
                        'gray'    => 'waka_kurikulum',
                        'gray'    => 'waka_kesiswaan',
                    ]),
                Tables\Columns\TextColumn::make('lembaga.nama')
                    ->label('Lembaga')
                    ->placeholder('-'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('resetPassword')
                    ->label('Reset Password')
                    ->form([
                        Forms\Components\TextInput::make('password')
                            ->label('Password Baru')
                            ->password()
                            ->required(),
                    ])
                    ->action(function (User $record, array $data) {
                        $record->password = Hash::make($data['password']);
                        $record->save();
                    })
                    ->requiresConfirmation()
                    ->color('warning'),

                Tables\Actions\DeleteAction::make()
                    ->visible(
                        fn(User $record) =>
                        $record->role !== 'yayasan' // Tidak boleh hapus super admin
                    ),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn() => auth()->user()->role === 'yayasan'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageUsers::route('/'),
        ];
    }
}
