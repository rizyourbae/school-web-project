<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use App\Support\Filament\OptimizedImageUpload;
use App\Support\ShareLinks;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Publikasi & Media';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Berita Madrasah';

    protected static ?string $modelLabel = 'Berita';

    public static function getPluralLabel(): string
    {
        return 'Berita';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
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
        /** @var News $record */
        return [
            'Kategori' => $record->category ?: '-',
            'Status' => $record->status === News::STATUS_PUBLISHED ? 'Terbit' : 'Draft',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return [
            'Prestasi' => 'Prestasi',
            'Kegiatan' => 'Kegiatan',
            'Pengumuman' => 'Pengumuman',
            'Keagamaan' => 'Keagamaan',
            'Akademik' => 'Akademik',
            'Ekstrakurikuler' => 'Ekstrakurikuler',
            'Alumni' => 'Alumni',
            'Sosial' => 'Sosial dan Pengabdian',
            'Sarana' => 'Sarana dan Prasarana',
            'Lain-lain' => 'Lain-lain',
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
                        Section::make('Tulis Berita')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Berita')
                                    ->placeholder('Tulis judul berita yang jelas dan informatif...')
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
                                    ->fileAttachmentsDirectory('uploads/berita/inline')
                                    ->extraInputAttributes(['style' => 'min-height: 360px'])
                                    ->required()
                                    ->live(onBlur: true),
                            ]),

                        Section::make('SEO & Tautan Bagikan')
                            ->description('Slug URL otomatis dibuat dari judul. Buka bagian ini jika ingin menyesuaikan.')
                            ->collapsed()
                            ->schema([
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->prefix('.../berita/')
                                    ->placeholder('otomatis-dari-judul-berita')
                                    ->helperText('URL unik berita. Otomatis dibuat dari judul jika dikosongkan.')
                                    ->maxLength(220)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state, Get $get): string => News::generateUniqueSlug(
                                        filled($state) ? $state : (string) $get('title'),
                                        $get('id'),
                                        'berita'
                                    )),
                                Placeholder::make('share_preview')
                                    ->label('Pratinjau Tautan Bagikan')
                                    ->content(fn (Get $get) => ShareLinks::previewHtml(
                                        title: $get('title'),
                                        slug: $get('slug'),
                                        content: $get('content'),
                                        prefix: 'berita',
                                        fallbackTitle: 'Judul Berita MAN 2 Samarinda',
                                        fallbackSlug: 'judul-berita',
                                        fallbackExcerpt: 'Ringkasan artikel berita akan tampil di sini saat dibagikan ke WhatsApp atau Google.',
                                    )),
                            ]),
                    ]),

                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Gambar Sampul')
                            ->schema([
                                OptimizedImageUpload::make('image', 'uploads/berita', maxWidth: 1600, recommendedRatio: '16:9')
                                    ->hiddenLabel()
                                    ->imagePreviewHeight('200')
                                    ->openable()
                                    ->downloadable()
                                    ->nullable(),
                            ]),

                        Section::make('Publikasi & Kategori')
                            ->schema([
                                ToggleButtons::make('status')
                                    ->label('Status Publikasi')
                                    ->inline()
                                    ->options(News::statusOptions())
                                    ->icons([
                                        News::STATUS_PUBLISHED => 'heroicon-o-check-circle',
                                        News::STATUS_DRAFT => 'heroicon-o-pencil-square',
                                    ])
                                    ->colors([
                                        News::STATUS_PUBLISHED => 'success',
                                        News::STATUS_DRAFT => 'gray',
                                    ])
                                    ->default(News::STATUS_PUBLISHED)
                                    ->live()
                                    ->required(),
                                DateTimePicker::make('published_at')
                                    ->label('Jadwal Tayang (Opsional)')
                                    ->helperText('Kosongkan untuk langsung tayang.')
                                    ->seconds(false)
                                    ->visible(fn (Get $get): bool => $get('status') === News::STATUS_PUBLISHED)
                                    ->nullable(),
                                Select::make('category')
                                    ->label('Kategori')
                                    ->options(self::categoryOptions())
                                    ->searchable()
                                    ->required(),
                                DatePicker::make('date')
                                    ->label('Tanggal Berita')
                                    ->default(now())
                                    ->required(),
                                TextInput::make('author')
                                    ->label('Penulis')
                                    ->default(fn (): ?string => auth()->user()?->name)
                                    ->placeholder('Humas MAN 2 Samarinda')
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->disk('public')
                    ->width(60)
                    ->height(40)
                    ->extraImgAttributes(['style' => 'object-fit: cover;']),
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(35)
                    ->searchable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->limit(28)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->copyable()
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === News::STATUS_PUBLISHED ? 'Terbit' : 'Draft')
                    ->color(fn (string $state): string => $state === News::STATUS_PUBLISHED ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('author')
                    ->label('Penulis')
                    ->limit(20)
                    ->sortable(),
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(News::statusOptions()),
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(self::categoryOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (News $record): string => route('berita.detail', $record), shouldOpenInNewTab: true)
                    ->visible(fn (News $record): bool => $record->isPublished()),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
