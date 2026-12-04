<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Berita')
                    ->columns(2)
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
                            })
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->placeholder('otomatis-dari-judul-berita')
                            ->helperText('URL unik berita. Otomatis dibuat dari judul jika dikosongkan.')
                            ->maxLength(220)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (?string $state, Get $get): string => News::generateUniqueSlug(
                                filled($state) ? $state : (string) $get('title'),
                                $get('id'),
                                'berita'
                            ))
                            ->columnSpanFull(),
                        TextInput::make('author')
                            ->label('Penulis')
                            ->nullable(),
                        DatePicker::make('date')
                            ->label('Tanggal Berita')
                            ->default(now())
                            ->required(),
                        Select::make('category')
                            ->label('Kategori')
                            ->options([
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
                            ])
                            ->searchable()
                            ->required(),
                        FileUpload::make('image')
                            ->label('Gambar Berita')
                            ->image()
                            ->imageEditor()
                            ->directory('uploads/berita')
                            ->disk('public')
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/berita', maxWidth: 1600))
                            ->nullable(),
                        RichEditor::make('content')
                            ->label('Isi Berita')
                            ->required()
                            ->columnSpanFull(),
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
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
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
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('view_public')
                    ->label('Lihat')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (News $record): string => route('berita.detail', $record), shouldOpenInNewTab: true),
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
