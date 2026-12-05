<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KkmNewsResource\Pages;
use App\Models\KkmNews;
use App\Support\Filament\OptimizedImageUpload;
use App\Support\ShareLinks;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KkmNewsResource extends Resource
{
    protected static ?string $model = KkmNews::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'KKM-MA';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Berita KKM-MA';

    protected static ?string $modelLabel = 'Berita KKM-MA';

    public static function getPluralLabel(): string
    {
        return 'Berita KKM-MA';
    }

    /**
     * @return array<int, string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'author', 'category', 'slug'];
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var KkmNews $record */
        return [
            'Kategori' => $record->category ?: '-',
            'Tanggal' => $record->date?->format('d M Y') ?? '-',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->columns(['lg' => 3])
            ->schema([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Tulis Berita KKM-MA')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Berita')
                                    ->required()
                                    ->maxLength(200)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation): void {
                                        if ($operation === 'create' || blank($get('slug'))) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                RichEditor::make('content')
                                    ->label('Isi Berita')
                                    ->fileAttachmentsDisk('public')
                                    ->fileAttachmentsDirectory('uploads/kkm/news/inline')
                                    ->extraInputAttributes(['style' => 'min-height: 320px'])
                                    ->required()
                                    ->live(onBlur: true),
                            ]),
                        Section::make('SEO & Tautan Bagikan')
                            ->collapsed()
                            ->schema([
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->prefix('.../kkm-ma/berita/')
                                    ->maxLength(220)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state, Get $get): string => KkmNews::generateUniqueSlug(
                                        filled($state) ? $state : (string) $get('title'),
                                        $get('id'),
                                        'berita-kkm'
                                    )),
                                Placeholder::make('share_preview')
                                    ->label('Pratinjau Tautan Bagikan')
                                    ->content(fn (Get $get) => ShareLinks::previewHtml(
                                        title: $get('title'),
                                        slug: $get('slug'),
                                        content: $get('content'),
                                        prefix: 'kkm-ma/berita',
                                        fallbackTitle: 'Berita KKM-MA Kota Samarinda',
                                        fallbackSlug: 'berita-kkm',
                                        fallbackExcerpt: 'Informasi dan publikasi kegiatan KKM-MA Kota Samarinda.',
                                    )),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Gambar Sampul')
                            ->schema([
                                OptimizedImageUpload::make('image', 'uploads/kkm/news', maxWidth: 1600, recommendedRatio: '16:9')
                                    ->hiddenLabel()
                                    ->imagePreviewHeight('200')
                                    ->openable()
                                    ->downloadable()
                                    ->nullable(),
                            ]),
                        Section::make('Metadata')
                            ->schema([
                                Select::make('category')
                                    ->label('Kategori')
                                    ->options(NewsResource::categoryOptions())
                                    ->searchable()
                                    ->nullable(),
                                DatePicker::make('date')
                                    ->label('Tanggal Berita')
                                    ->default(now())
                                    ->required(),
                                TextInput::make('author')
                                    ->label('Penulis')
                                    ->default(fn (): ?string => auth()->user()?->name)
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Gambar')->disk('public')->width(64)->height(42),
                TextColumn::make('title')->label('Judul')->limit(36)->searchable(),
                TextColumn::make('category')->label('Kategori')->badge()->sortable(),
                TextColumn::make('date')->label('Tanggal')->date('d M Y')->sortable(),
            ])
            ->defaultSort('date', 'desc')
            ->actions([
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (KkmNews $record): string => route('kkm.berita.detail', $record), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKkmNews::route('/'),
            'create' => Pages\CreateKkmNews::route('/create'),
            'edit' => Pages\EditKkmNews::route('/{record}/edit'),
        ];
    }
}
