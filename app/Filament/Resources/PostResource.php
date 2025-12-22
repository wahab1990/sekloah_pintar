<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationGroup = 'Landing Page';
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationLabel = 'Berita';
protected static ?int $navigationSort = 2;
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\TextInput::make('title')
                ->label('Judul Berita')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(
                    fn($set, $state) =>
                    $set('slug', \Illuminate\Support\Str::slug($state))
                )
                ->maxLength(200),

            Forms\Components\TextInput::make('slug')
                ->label('Slug URL (otomatis)')
                ->disabled(),

            Forms\Components\FileUpload::make('image')
                ->label('Gambar Header')
                ->image()
                ->disk('public')
                ->directory('posts'),

            Forms\Components\Textarea::make('excerpt')
                ->label('Ringkasan Berita')
                ->rows(3),

            Forms\Components\RichEditor::make('body')
                ->label('Isi Berita')
                ->columnSpanFull()
                ->required(),

            Forms\Components\TextInput::make('seo_description')
                ->label('SEO Description')
                ->maxLength(200)
                ->helperText('Untuk meta description di Google'),

            Forms\Components\Toggle::make('is_published')
                ->label('Publish Sekarang?')
                ->live()
                ->default(false),

            Forms\Components\DateTimePicker::make('published_at')
                ->label('Tanggal Publish')
                ->visible(fn($get) => $get('is_published') == true)
                ->default(now()),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([

            Tables\Columns\ImageColumn::make('image')
                ->label('Foto')
                ->square(),

            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->sortable(),

            Tables\Columns\BadgeColumn::make('is_published')
                ->label('Status')
                ->formatStateUsing(fn($state) => $state ? 'Published' : 'Draft')
                ->colors([
                    'success' => fn($state) => $state,
                    'gray'    => fn($state) => ! $state,
                ]),

            Tables\Columns\TextColumn::make('published_at')
                ->label('Dipublikasikan')
                ->date('d M Y')
                ->sortable(),
        ])
            ->defaultSort('published_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit'   => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
