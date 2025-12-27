<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Models\Lead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationGroup = 'CRM';
    protected static ?string $navigationLabel = 'Lead (Pipeline)';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Lead')
                ->schema([
                    Forms\Components\Select::make('pelanggan_id')
                        ->relationship('pelanggan', 'nama')
                        ->searchable()
                        ->required()
                        ->label('Pelanggan'),
                    Forms\Components\TextInput::make('sumber')->label('Sumber Lead')->placeholder('FB Ads / IG Ads / Organik'),
                    Forms\Components\TextInput::make('produk_minat')->label('Produk Minat')->placeholder('Nama produk yang diminati'),
                    Forms\Components\Select::make('status')
                        ->options([
                            'baru' => 'Baru',
                            'dihubungi' => 'Dihubungi',
                            'nego' => 'Negosiasi',
                            'invoice' => 'Invoice',
                            'paid' => 'Paid',
                            'delivery' => 'Delivery',
                            'support' => 'Support',
                            'selesai' => 'Selesai',
                            'batal' => 'Batal',
                        ])->required(),
                    Forms\Components\DateTimePicker::make('followup_berikutnya')
                        ->label('Follow-up Berikutnya')
                        ->seconds(false),
                    Forms\Components\Select::make('assigned_to')
                        ->relationship('assignedUser', 'name')
                        ->searchable()
                        ->label('PIC (Sales/Admin)'),
                    Forms\Components\Textarea::make('kebutuhan')->rows(4)->label('Kebutuhan / Catatan'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pelanggan.nama')->label('Pelanggan')->searchable(),
                Tables\Columns\TextColumn::make('sumber')->label('Sumber')->badge(),
                Tables\Columns\TextColumn::make('produk_minat')->label('Minat')->wrap(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('followup_berikutnya')->dateTime('d M Y H:i')->label('Follow-up'),
                Tables\Columns\TextColumn::make('assignedUser.name')->label('PIC'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('id','desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
