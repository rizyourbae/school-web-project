<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Support\Filament\OptimizedImageUpload;
use App\Support\ShareLinks;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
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

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Publikasi & Media';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Kegiatan Madrasah';

    protected static ?string $modelLabel = 'Kegiatan';

    public static function getPluralLabel(): string
    {
        return 'Kegiatan';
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
        return ['title', 'location', 'slug'];
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Event $record */
        return [
            'Lokasi' => $record->location ?: '-',
            'Tanggal' => $record->event_date?->format('d M Y') ?? '-',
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
                        Tabs::make('EventTabs')
                            ->tabs([
                                Tabs\Tab::make('Konten Kegiatan')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Judul Kegiatan')
                                            ->placeholder('Tulis nama kegiatan atau agenda madrasah...')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation): void {
                                                if ($operation === 'create' || blank($get('slug'))) {
                                                    $set('slug', Str::slug((string) $state));
                                                }
                                            }),
                                        RichEditor::make('content')
                                            ->label('Konten Kegiatan')
                                            ->fileAttachmentsDisk('public')
                                            ->fileAttachmentsDirectory('uploads/events/inline')
                                            ->extraInputAttributes(['style' => 'min-height: 320px'])
                                            ->required()
                                            ->live(onBlur: true),
                                    ]),
                                Tabs\Tab::make('Jadwal & Rundown')
                                    ->schema([
                                        TextInput::make('title_schedule')
                                            ->label('Judul Bagian Jadwal (Opsional)')
                                            ->placeholder('Contoh: Rundown Acara')
                                            ->nullable(),
                                        Repeater::make('schedule')
                                            ->label('Jadwal Kegiatan (Opsional)')
                                            ->schema([
                                                TextInput::make('time')->label('Waktu / Sesi')->nullable(),
                                                TextInput::make('title_schedule')->label('Judul Agenda')->nullable(),
                                                Textarea::make('description')->label('Deskripsi')->rows(2)->nullable(),
                                            ])
                                            ->columns(1)
                                            ->minItems(0)
                                            ->maxItems(10)
                                            ->nullable(),
                                    ]),
                            ]),

                        Section::make('SEO & Tautan Bagikan')
                            ->description('Slug URL otomatis dibuat dari judul. Buka bagian ini jika ingin menyesuaikan.')
                            ->collapsed()
                            ->schema([
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->prefix('.../informasi/')
                                    ->placeholder('otomatis-dari-judul-kegiatan')
                                    ->helperText('URL unik kegiatan. Otomatis dibuat dari judul jika dikosongkan.')
                                    ->maxLength(220)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state, Get $get): string => Event::generateUniqueSlug(
                                        filled($state) ? $state : (string) $get('title'),
                                        $get('id'),
                                        'kegiatan'
                                    )),
                                Placeholder::make('share_preview')
                                    ->label('Pratinjau Tautan Bagikan')
                                    ->content(fn (Get $get) => ShareLinks::previewHtml(
                                        title: $get('title'),
                                        slug: $get('slug'),
                                        content: $get('content'),
                                        prefix: 'informasi',
                                        fallbackTitle: 'Judul Agenda MAN 2 Samarinda',
                                        fallbackSlug: 'judul-kegiatan',
                                        fallbackExcerpt: 'Detail jadwal dan lokasi kegiatan madrasah akan tampil di sini.',
                                    )),
                            ]),
                    ]),

                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Gambar Sampul')
                            ->schema([
                                OptimizedImageUpload::make('image', 'uploads/events', maxWidth: 1600, recommendedRatio: '16:9')
                                    ->hiddenLabel()
                                    ->imagePreviewHeight('200')
                                    ->openable()
                                    ->downloadable()
                                    ->nullable(),
                            ]),

                        Section::make('Publikasi & Waktu')
                            ->schema([
                                ToggleButtons::make('status')
                                    ->label('Status Publikasi')
                                    ->inline()
                                    ->options(Event::statusOptions())
                                    ->icons([
                                        Event::STATUS_PUBLISHED => 'heroicon-o-check-circle',
                                        Event::STATUS_DRAFT => 'heroicon-o-pencil-square',
                                    ])
                                    ->colors([
                                        Event::STATUS_PUBLISHED => 'success',
                                        Event::STATUS_DRAFT => 'gray',
                                    ])
                                    ->default(Event::STATUS_PUBLISHED)
                                    ->live()
                                    ->required(),
                                DateTimePicker::make('published_at')
                                    ->label('Jadwal Tayang (Opsional)')
                                    ->helperText('Kosongkan untuk langsung tayang.')
                                    ->seconds(false)
                                    ->visible(fn (Get $get): bool => $get('status') === Event::STATUS_PUBLISHED)
                                    ->nullable(),
                                DatePicker::make('event_date')
                                    ->label('Tanggal Kegiatan')
                                    ->required(),
                                TextInput::make('event_time')
                                    ->label('Jam Kegiatan')
                                    ->placeholder('Contoh: 08.00 - 12.00 WITA')
                                    ->nullable(),
                                TextInput::make('location')
                                    ->label('Lokasi')
                                    ->required(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->width(80)
                    ->height(60),
                TextColumn::make('title')
                    ->label('Judul Kegiatan')
                    ->searchable()
                    ->limit(35),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->limit(28)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->copyable()
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === Event::STATUS_PUBLISHED ? 'Terbit' : 'Draft')
                    ->color(fn (string $state): string => $state === Event::STATUS_PUBLISHED ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('event_time')
                    ->label('Jam'),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(25),
            ])
            ->defaultSort('event_date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Event::statusOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Event $record): string => route('informasi.detail', $record), shouldOpenInNewTab: true)
                    ->visible(fn (Event $record): bool => $record->isPublished()),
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
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
