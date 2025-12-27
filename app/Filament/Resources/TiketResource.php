<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TiketResource\Pages;
use App\Models\Tiket;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\Filter;

class TiketResource extends Resource
{
    protected static ?string $model = Tiket::class;

    protected static ?string $slug = 'tikets';

    protected static ?string $navigationIcon  = 'heroicon-o-lifebuoy';
    protected static ?string $navigationLabel = 'Tiket Support';
    protected static ?string $navigationGroup = 'Support';

    /**
     * BADGE ANGKA DI SIDEBAR (UNREAD ADMIN)
     */
    public static function getNavigationBadge(): ?string
    {
        $count = Tiket::whereHas('balasan', function ($q) {
            $q->latest()->where('pengirim', 'pelanggan');
        })->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)

            ->columns([
                // 🔴 BADGE BARU (UNREAD)
                TextColumn::make('unread')
                    ->label('')
                    ->getStateUsing(fn (Tiket $record) =>
                        $record->is_unread_for_admin ? 'BARU' : null
                    )
                    ->badge()
                    ->color('danger'),

                TextColumn::make('kode')
                    ->label('Kode')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('subjek')
                    ->label('Subjek')
                    ->limit(40)
                    ->wrap(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'primary' => 'open',
                        'warning' => 'proses',
                        'success' => 'selesai',
                        'gray'    => 'ditutup',
                    ]),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])

            ->filters([
                // FILTER UNREAD
                Filter::make('unread')
                    ->label('Belum Dibalas')
                    ->query(fn ($query) =>
                        $query->whereHas('balasan', function ($q) {
                            $q->latest()->where('pengirim', 'pelanggan');
                        })
                    ),
            ])

            ->actions([
                Action::make('reply')
                    ->label('Lihat & Balas')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('primary')
                    ->url(fn (Tiket $record) =>
                        self::getUrl('reply', ['record' => $record->id])
                    ),
            ])

            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTikets::route('/'),
            'reply' => Pages\ReplyTiket::route('/{record}/reply'),
        ];
    }
}
