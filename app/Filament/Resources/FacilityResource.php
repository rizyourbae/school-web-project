<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FacilityResource\Pages;
use App\Models\Facility;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class FacilityResource extends Resource
{
    protected static ?string $model = Facility::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'SDM & Fasilitas';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Fasilitas Madrasah';

    protected static ?string $modelLabel = 'Fasilitas Madrasah';

    public static function getPluralLabel(): string
    {
        return 'Fasilitas Madrasah';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Fasilitas')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Fasilitas')
                            ->required()
                            ->columnSpanFull(),
                        Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Akademik' => 'Akademik',
                                'Umum' => 'Umum',
                                'Ekstrakurikuler' => 'Ekstrakurikuler',
                            ])
                            ->nullable(),
                        Select::make('featured_type')
                            ->label('Tipe Penempatan')
                            ->options([
                                'introduction' => 'Introduction (Foto Utama Atas)',
                                'accent' => 'Accent (Foto Samping Atas)',
                                'gallery' => 'Campus Gallery (Galeri Bawah)',
                            ])
                            ->default('gallery')
                            ->required(),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->nullable()
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Foto')
                            ->image()
                            ->imageEditor()
                            ->directory('uploads/fasilitas')
                            ->disk('public')
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/fasilitas', maxWidth: 1600))
                            ->nullable()
                            ->columnSpanFull(),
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
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('featured_type')
                    ->label('Penempatan Foto')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'introduction' => 'Introduction (Foto Utama Atas)',
                        'accent' => 'Accent (Foto Samping Atas)',
                        'gallery' => 'Campus Gallery (Galeri Bawah)',
                        default => '-',
                    }),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(40),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('featured_type')
                    ->label('Penempatan')
                    ->options([
                        'introduction' => 'Introduction (Foto Utama)',
                        'accent' => 'Accent (Foto Samping)',
                        'gallery' => 'Campus Gallery',
                    ]),
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'Akademik' => 'Akademik',
                        'Umum' => 'Umum',
                        'Ekstrakurikuler' => 'Ekstrakurikuler',
                    ]),
            ])
            ->actions([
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
            'index' => Pages\ListFacilities::route('/'),
            'create' => Pages\CreateFacility::route('/create'),
            'edit' => Pages\EditFacility::route('/{record}/edit'),
        ];
    }
}
