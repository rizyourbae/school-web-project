<?php

namespace App\Filament\Resources\BerandaResource\Pages;

use App\Filament\Resources\BerandaResource;
use App\Filament\Resources\Pages\SingletonListRecords;

class ListBerandas extends SingletonListRecords
{
    protected static string $resource = BerandaResource::class;

    protected static ?string $title = 'Halaman Beranda';

    public function getSubheading(): ?string
    {
        return 'Kelola konten utama halaman depan portal madrasah.';
    }
}
