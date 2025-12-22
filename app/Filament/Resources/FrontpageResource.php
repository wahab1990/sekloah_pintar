<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FrontpageResource\Pages;
use App\Models\Frontpage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FrontpageResource extends Resource
{
    protected static ?string $model = Frontpage::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?string $navigationLabel = 'Frontpage Utama';
    protected static ?string $slug = 'frontpage-settings';
protected static ?int $navigationSort = 0;
    protected static ?string $recordTitleAttribute = 'seo_title';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Kontrol Tampilan Section')
                ->description('Aktifkan atau nonaktifkan section pada halaman depan.')
                ->schema([
                    Forms\Components\Toggle::make('show_program_section')->label('Program Unggulan'),
                    Forms\Components\Toggle::make('show_unit_section')->label('Unit Pendidikan'),
                    Forms\Components\Toggle::make('show_app_section')->label('Aplikasi'),
                    Forms\Components\Toggle::make('show_gallery_section')->label('Galeri'),
                    Forms\Components\Toggle::make('show_testimoni_section')->label('Testimoni'),
                    Forms\Components\Toggle::make('show_video_section')->label('Video Profil'),
                    Forms\Components\Toggle::make('show_whatsapp_chat')->label('Floating WhatsApp Chat'),
                ])
                ->columns(3)
                ->collapsible(),

            Forms\Components\Section::make('Video Profil Pesantren')
                ->schema([
                    Forms\Components\TextInput::make('video_title')
                        ->label('Judul Video Profil'),
                    Forms\Components\TextInput::make('video_url')
                        ->label('URL Video (YouTube Embed)')
                        ->placeholder('https://www.youtube.com/embed/...'),
                ])
                ->collapsible(),

            Forms\Components\Section::make('SEO & Media Sharing')
                ->schema([
                    Forms\Components\TextInput::make('seo_title')
                        ->label('SEO Title')
                        ->maxLength(70),
                    Forms\Components\Textarea::make('seo_description')
                        ->label('Deskripsi SEO')
                        ->maxLength(160)
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('seo_og_image')
                        ->label('OG Image (Facebook / WhatsApp)')
                        ->image()
                        ->imageEditor()
                        ->directory('frontpage/seo')
                        ->disk('public')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->collapsible(),

            Forms\Components\Section::make('WhatsApp Live Chat')
                ->schema([
                    Forms\Components\TextInput::make('whatsapp_chat_number')
                        ->label('Nomor WA')
                        ->helperText('Override nomor default Yayasan.'),
                    Forms\Components\Textarea::make('whatsapp_chat_text')
                        ->label('Pesan Default')
                        ->rows(2)
                        ->default('Assalamualaikum, saya ingin bertanya tentang pendaftaran santri.'),
                ])
                ->columns(2)
                ->collapsible(),

            Forms\Components\Section::make('Tombol Aksi Utama')
                ->description('Tombol utama di bagian Hero Slide.')
                ->schema([
                    Forms\Components\TextInput::make('ppdb_button_text')->label('Teks Tombol PPDB'),
                    Forms\Components\TextInput::make('ppdb_button_url')->label('Link PPDB'),

                    Forms\Components\TextInput::make('login_button_text')->label('Teks Tombol Login'),
                    Forms\Components\TextInput::make('login_button_url')->label('Link Login Admin'),
                ])
                ->columns(2)
                ->collapsible(),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                Tables\Columns\IconColumn::make('show_program_section')->label('Program')->boolean(),
                Tables\Columns\IconColumn::make('show_unit_section')->label('Unit')->boolean(),
                Tables\Columns\IconColumn::make('show_gallery_section')->label('Galeri')->boolean(),
                Tables\Columns\IconColumn::make('show_testimoni_section')->label('Testimoni')->boolean(),
                Tables\Columns\IconColumn::make('show_video_section')->label('Video')->boolean(),
                Tables\Columns\IconColumn::make('show_whatsapp_chat')->label('WA')->boolean(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFrontpages::route('/'),
            'edit'  => Pages\EditFrontpage::route('/{record}/edit'),
        ];
    }
}
