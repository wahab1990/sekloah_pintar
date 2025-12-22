<?php

namespace App\Filament\Resources;

use App\Models\WaliSantri;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use App\Filament\Resources\WaliSantriResource\Pages;

class WaliSantriResource extends Resource
{
    protected static ?string $model = WaliSantri::class;

    protected static ?string $modelLabel = 'Wali Murid';
    protected static ?string $pluralModelLabel = 'Wali Murid';
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Wali Murid';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Wali Murid')
                ->schema([
                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Wali')
                        ->required(),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->unique(ignoreRecord: true),

                    Forms\Components\TextInput::make('no_hp')
                        ->label('Nomor WhatsApp')
                        ->tel()
                        ->placeholder('08xxxxxxxxxx')
                        ->helperText('Contoh: 08xxxxx, nanti otomatis menjadi +62 untuk WA'),

                    Forms\Components\Textarea::make('alamat')
                        ->label('Alamat Lengkap')
                        ->rows(2),

                    Forms\Components\TextInput::make('pekerjaan')
                        ->label('Pekerjaan')
                        ->maxLength(100),
                ])
                ->columns(2),

            Forms\Components\Section::make('Keamanan Akun')
                ->schema([
                    Forms\Components\TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                        ->dehydrated(fn($state) => filled($state))
                        ->required(fn($record) => !$record)
                        ->helperText('Kosongkan saat edit jika tidak ingin mengubah password.')
                ]),

            Forms\Components\Section::make('Foto Profil (Opsional)')
                ->schema([
                    Forms\Components\FileUpload::make('foto')
                        ->label('Foto')
                        ->image()
                        ->directory('wali_santri')
                        ->disk('public')
                        ->maxSize(2048)
                        ->imageEditor(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('no_hp')
                    ->label('WhatsApp')
                    ->formatStateUsing(fn($state) => $state ?: '-')
                    ->url(fn($record) => $record->no_hp ? 'https://wa.me/' . preg_replace('/^0/', '62', preg_replace('/\D/', '', $record->no_hp)) : null)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('siswas_count')
                    ->counts('siswas')
                    ->label('Jumlah Anak')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime()
                    ->sortable(),
            ])

            ->defaultSort('created_at', 'desc')

            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWaliSantris::route('/'),
            'create' => Pages\CreateWaliSantri::route('/create'),
            'edit' => Pages\EditWaliSantri::route('/{record}/edit'),
        ];
    }
}
