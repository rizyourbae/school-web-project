<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Filament\Resources\Pages\SingletonListRecords;
use App\Filament\Resources\ProfileResource;

class ListProfiles extends SingletonListRecords
{
    protected static string $resource = ProfileResource::class;

    protected static ?string $title = 'Halaman Profil';

    public function getSubheading(): ?string
    {
        return 'Kelola profil resmi, visi misi, sambutan kepala madrasah, dan linimasa sejarah.';
    }
}
