<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\InteractsWithSingletonResource;
use App\Filament\Resources\GalleryHeroResource\Pages;
use App\Models\GalleryHero;
use App\Support\Filament\OptimizedImageUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryHeroResource extends Resource
{
    use InteractsWithSingletonResource;

    protected static ?string $model = GalleryHero::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';

    protected static ?string $navigationGroup = 'Publikasi & Media';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Banner Galeri';

    protected static ?string $modelLabel = 'Banner Galeri';

    public static function getPluralLabel(): string
    {
        return 'Banner Galeri';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Banner Halaman Galeri')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required(),
                        Textarea::make('subtitle')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(3),
                        OptimizedImageUpload::make('image', 'uploads/galeri', maxWidth: 1600, recommendedRatio: '16:9')
                            ->label('Gambar Hero')
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Gambar Banner')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('title')
                    ->label('Judul'),
                TextColumn::make('subtitle')
                    ->label('Sub Judul')
                    ->limit(40),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryHeroes::route('/'),
            'create' => Pages\CreateGalleryHero::route('/create'),
            'edit' => Pages\EditGalleryHero::route('/{record}/edit'),
        ];
    }
}
