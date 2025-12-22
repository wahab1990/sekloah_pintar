<?php

namespace App\Filament\Resources\SiswaPpdbResource\Pages;

use App\Filament\Resources\SiswaPpdbResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Forms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Helpers\Fonnte;

class ViewSiswaPpdb extends ViewRecord
{
    protected static string $resource = SiswaPpdbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('whatsapp')
                ->label('Kirim WA')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->requiresConfirmation()
                ->action(function ($record) {
                    if (!$record->wali?->no_hp) {
                        Notification::make()->title('No HP wali tidak tersedia!')
                            ->danger()->send();
                        return;
                    }
                    Fonnte::send(
                        $record->wali->no_hp,
                        "📌 *Informasi PPDB*\n\n" .
                            "Status terbaru PPDB Ananda *{$record->nama_lengkap}*: *" .
                            ucfirst(str_replace('_', ' ', $record->status)) . "*."
                    );
                    Notification::make()->title("Notifikasi terkirim!")
                        ->success()->send();
                }),
        ];
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Identitas Calon Siswa')
                    ->schema([
                        Forms\Components\TextInput::make('kode_pendaftaran')
                            ->label('Kode Pendaftaran')
                            ->disabled(),

                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->disabled(),

                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan'
                            ])
                            ->disabled(),

                        Forms\Components\TextInput::make('lembaga_id')
                            ->label('Lembaga Tujuan')
                            ->disabled()
                            ->formatStateUsing(fn($record) => $record->lembaga?->nama ?? '-')
                            ->dehydrated(false),

                        Forms\Components\TextInput::make('status')
                            ->label('Status Pendaftaran')
                            ->disabled()
                            ->formatStateUsing(
                                fn($state) => strtoupper(str_replace('_', ' ', $state))
                            ),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Alamat Siswa')
                    ->schema([
                        Forms\Components\Textarea::make('alamat')->disabled(),
                    ]),

                Forms\Components\Section::make('Informasi Wali PPDB')
                    ->schema([
                        Forms\Components\TextInput::make('wali_nama')
                            ->label('Nama Wali')
                            ->disabled()
                            ->formatStateUsing(fn($record) => $record->wali?->nama ?? '-')
                            ->dehydrated(false),

                        Forms\Components\TextInput::make('wali_no_hp')
                            ->label('No HP (WA)')
                            ->disabled()
                            ->formatStateUsing(fn($record) => $record->wali?->no_hp ?? '-')
                            ->dehydrated(false),
                    ])
                    ->columns(2),


                Forms\Components\Section::make('Jadwal Tes')
                    ->schema([
                        Forms\Components\TextInput::make('jadwal_tes_tanggal')
                            ->label('Tanggal Tes')
                            ->disabled()
                            ->formatStateUsing(fn($record) => $record->tanggal_tes?->format('d-m-Y') ?? '-')
                            ->dehydrated(false),

                        Forms\Components\TextInput::make('jadwal_tes_waktu')
                            ->label('Jam Tes')
                            ->disabled()
                            ->formatStateUsing(fn($record) => \Carbon\Carbon::parse($record->waktu_tes)->format('H:i') ?? '-')
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->visible(fn($record) => $record->status === 'tes'),


                Forms\Components\Section::make('Berkas Unggahan')
                    ->description('Klik untuk melihat berkas')
                    ->schema([
                        Forms\Components\FileUpload::make('foto')
                            ->label('Foto Siswa')
                            ->image()
                            ->directory('ppdb/foto')
                            ->downloadable()
                            ->openable()
                            ->disabled(),

                        Forms\Components\FileUpload::make('scan_kk')
                            ->label('Kartu Keluarga')
                            ->directory('ppdb/kk')
                            ->downloadable()
                            ->openable()
                            ->disabled(),

                        Forms\Components\FileUpload::make('scan_akta')
                            ->label('Akte Kelahiran')
                            ->directory('ppdb/akta')
                            ->downloadable()
                            ->openable()
                            ->disabled(),

                        Forms\Components\FileUpload::make('scan_ijazah')
                            ->label('Ijazah')
                            ->directory('ppdb/ijazah')
                            ->downloadable()
                            ->openable()
                            ->disabled(),

                        Forms\Components\FileUpload::make('scan_kip')
                            ->label('KIP (Jika Ada)')
                            ->directory('ppdb/kip')
                            ->downloadable()
                            ->openable()
                            ->disabled(),
                    ])
                    ->columns(2),
            ]);
    }
}
