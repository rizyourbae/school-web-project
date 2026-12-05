<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KkmEventResource\Pages;
use App\Models\KkmEvent;
use App\Support\Filament\OptimizedImageUpload;
use App\Support\ShareLinks;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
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

class KkmEventResource extends Resource
{
    protected static ?string $model = KkmEvent::class;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'KKM-MA';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Kegiatan KKM-MA';

    protected static ?string $modelLabel = 'Kegiatan KKM-MA';

    public static function getPluralLabel(): string
    {
        return 'Kegiatan KKM-MA';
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
        /** @var KkmEvent $record */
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
                        Tabs::make('KkmEventTabs')
                            ->tabs([
                                Tabs\Tab::make('Konten Kegiatan')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Judul Kegiatan')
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
                                            ->fileAttachmentsDirectory('uploads/kkm/events/inline')
                                            ->extraInputAttributes(['style' => 'min-height: 300px'])
                                            ->required()
                                            ->live(onBlur: true),
                                    ]),
                                Tabs\Tab::make('Jadwal & Rundown')
                                    ->schema([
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
                            ->collapsed()
                            ->schema([
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->prefix('.../kkm-ma/kegiatan/')
                                    ->maxLength(220)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state, Get $get): string => KkmEvent::generateUniqueSlug(
                                        filled($state) ? $state : (string) $get('title'),
                                        $get('id'),
                                        'kegiatan-kkm'
                                    )),
                                Placeholder::make('share_preview')
                                    ->label('Pratinjau Tautan Bagikan')
                                    ->content(fn (Get $get) => ShareLinks::previewHtml(
                                        title: $get('title'),
                                        slug: $get('slug'),
                                        content: $get('content'),
                                        prefix: 'kkm-ma/kegiatan',
                                        fallbackTitle: 'Agenda KKM-MA Kota Samarinda',
                                        fallbackSlug: 'kegiatan-kkm',
                                        fallbackExcerpt: 'Agenda pertemuan dan koordinasi KKM-MA Kota Samarinda.',
                                    )),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Gambar Sampul')
                            ->schema([
                                OptimizedImageUpload::make('image', 'uploads/kkm/events', maxWidth: 1600, recommendedRatio: '16:9')
                                    ->hiddenLabel()
                                    ->imagePreviewHeight('200')
                                    ->openable()
                                    ->downloadable()
                                    ->nullable(),
                            ]),
                        Section::make('Waktu & Lokasi')
                            ->schema([
                                DatePicker::make('event_date')->label('Tanggal Kegiatan')->required(),
                                TextInput::make('event_time')->label('Jam Kegiatan')->placeholder('08.00 - 12.00 WITA')->nullable(),
                                TextInput::make('location')->label('Lokasi')->nullable(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Foto')->disk('public')->width(64)->height(42),
                TextColumn::make('title')->label('Judul Kegiatan')->limit(36)->searchable(),
                TextColumn::make('event_date')->label('Tanggal')->date('d M Y')->sortable(),
                TextColumn::make('location')->label('Lokasi')->limit(25),
            ])
            ->defaultSort('event_date', 'desc')
            ->actions([
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (KkmEvent $record): string => route('kkm.kegiatan.detail', $record), shouldOpenInNewTab: true),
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
            'index' => Pages\ListKkmEvents::route('/'),
            'create' => Pages\CreateKkmEvent::route('/create'),
            'edit' => Pages\EditKkmEvent::route('/{record}/edit'),
        ];
    }
}
