<?php

namespace App\Filament\Resources\GalleryHeroResource\Pages;

use App\Filament\Resources\GalleryHeroResource;
use App\Filament\Resources\Pages\SingletonListRecords;

class ListGalleryHeroes extends SingletonListRecords
{
    protected static string $resource = GalleryHeroResource::class;

    protected static ?string $title = 'Header Galeri Madrasah';

    public function getSubheading(): ?string
    {
        return 'Kelola banner dan teks pengantar halaman galeri.';
    }
}
