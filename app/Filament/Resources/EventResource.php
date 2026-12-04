<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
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
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('EventTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tabs\Tab::make('Data Kegiatan')
                            ->columns(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Foto Kegiatan')
                                    ->directory('uploads/events')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->imagePreviewHeight('150')
                                    ->maxSize(5120)
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/events', maxWidth: 1600))
                                    ->nullable()
                                    ->columnSpanFull(),
                                TextInput::make('title')
                                    ->label('Judul Kegiatan')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation): void {
                                        if ($operation === 'create' || blank($get('slug'))) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    })
                                    ->columnSpanFull(),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->placeholder('otomatis-dari-judul-kegiatan')
                                    ->helperText('URL unik kegiatan. Otomatis dibuat dari judul jika dikosongkan.')
                                    ->maxLength(220)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true)
                                    ->dehydrateStateUsing(fn (?string $state, Get $get): string => Event::generateUniqueSlug(
                                        filled($state) ? $state : (string) $get('title'),
                                        $get('id'),
                                        'kegiatan'
                                    ))
                                    ->columnSpanFull(),
                                DatePicker::make('event_date')
                                    ->label('Tanggal Kegiatan')
                                    ->required(),
                                TextInput::make('event_time')
                                    ->label('Jam Kegiatan')
                                    ->placeholder('Contoh: 08.00 - 12.00 WITA')
                                    ->nullable(),
                                TextInput::make('location')
                                    ->label('Lokasi')
                                    ->required()
                                    ->columnSpanFull(),
                                RichEditor::make('content')
                                    ->label('Konten Kegiatan')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),
                        Tabs\Tab::make('Jadwal Kegiatan')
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
            ->filters([])
            ->actions([
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Event $record): string => route('informasi.detail', $record), shouldOpenInNewTab: true),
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
