<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationGroup = 'CRM';
    protected static ?string $navigationIcon  = 'heroicon-o-globe-alt';
    protected static ?string $navigationLabel = 'Aplikasi';
    protected static ?string $pluralModelLabel = 'Aplikasi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Aplikasi')
                ->schema([
                    Forms\Components\Select::make('produk_id')
                        ->relationship('produk', 'nama')
                        ->required()
                        ->searchable(),

                    Forms\Components\Select::make('pelanggan_id')
                        ->relationship('pelanggan', 'nama')
                        ->searchable()
                        ->nullable(),

                    Forms\Components\TextInput::make('nama_instansi')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('jenis_instansi')
                        ->options([
                            'sekolah'   => 'Sekolah',
                            'pesantren' => 'Pesantren',
                            'umkm'      => 'UMKM',
                            'yayasan'   => 'Yayasan',
                            'lainnya'   => 'Lainnya',
                        ])
                        ->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Domain & Layanan')
                ->schema([
                    Forms\Components\TextInput::make('domain')
                        ->placeholder('contoh: sekolahku.sch.id')
                        ->unique(ignoreRecord: true),

                    Forms\Components\TextInput::make('subdomain')
                        ->placeholder('contoh: sekolahku.aplikasi.id')
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('model_layanan')
                        ->options([
                            'saas'        => 'SaaS (Domain / Subdomain)',
                            'source_code' => 'Source Code (Beli Putus)',
                        ])
                        ->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Status & Kontrol')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options([
                            'pending'  => 'Menunggu Verifikasi',
                            'aktif'    => 'Aktif',
                            'ditolak'  => 'Ditolak',
                            'nonaktif' => 'Nonaktif',
                        ])
                        ->required(),

                    Forms\Components\Textarea::make('catatan_admin')
                        ->rows(3),

                    Forms\Components\DateTimePicker::make('activated_at'),
                    Forms\Components\DateTimePicker::make('expired_at'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_instansi')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('produk.nama')
                    ->label('Produk')
                    ->sortable(),

                Tables\Columns\TextColumn::make('model_layanan')
                    ->badge()
                    ->colors([
                        'primary' => 'saas',
                        'warning' => 'source_code',
                    ]),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'aktif',
                        'danger'  => 'ditolak',
                        'gray'    => 'nonaktif',
                    ]),

                Tables\Columns\TextColumn::make('domain')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('subdomain')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'aktif'   => 'Aktif',
                    ]),

                Tables\Filters\SelectFilter::make('model_layanan')
                    ->options([
                        'saas'        => 'SaaS',
                        'source_code' => 'Source Code',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

                Tables\Actions\Action::make('Aktifkan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn ($record) => $record->update([
                        'status'       => 'aktif',
                        'activated_at' => now(),
                    ])),

                Tables\Actions\Action::make('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Forms\Components\Textarea::make('catatan_admin')
                            ->required(),
                    ])
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(fn ($record, $data) => $record->update([
                        'status'         => 'ditolak',
                        'catatan_admin'  => $data['catatan_admin'],
                    ])),

                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'edit'   => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}
