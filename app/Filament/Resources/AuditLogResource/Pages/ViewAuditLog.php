<?php

namespace App\Filament\Resources\AuditLogResource\Pages;

use App\Filament\Resources\AuditLogResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;

class ViewAuditLog extends ViewRecord
{
    protected static string $resource = AuditLogResource::class;

    protected function getHeaderActions(): array
    {
        return []; // Audit log read-only, tidak ada Edit/Delete
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Umum')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Pengguna')
                            ->placeholder('User tidak ditemukan'),

                        TextEntry::make('user.email')
                            ->label('Email'),

                        TextEntry::make('action')
                            ->label('Aksi')
                            ->badge()
                            ->colors([
                                'success' => 'create',
                                'warning' => 'update',
                                'danger'  => 'delete',
                            ])
                            ->formatStateUsing(fn($state) => ucfirst($state)),

                        TextEntry::make('model')
                            ->label('Model'),

                        TextEntry::make('created_at')
                            ->label('Waktu')
                            ->dateTime('d M Y H:i:s'),

                        TextEntry::make('ip_address')
                            ->label('IP Address'),

                        TextEntry::make('user_agent')
                            ->label('User Agent')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Detail Perubahan')
                    ->schema([
                        ViewEntry::make('detail')
                            ->label('Detail Perubahan')
                            ->state(fn($record) => $record->detail ?? [])
                            ->view('filament.audit-log.detail')
                            ->columnSpanFull(),
                    ]),

            ]);
    }
}
