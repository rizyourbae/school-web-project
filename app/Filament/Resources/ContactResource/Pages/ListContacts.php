<?php

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Resources\ContactResource;
use App\Filament\Resources\Pages\SingletonListRecords;

class ListContacts extends SingletonListRecords
{
    protected static string $resource = ContactResource::class;

    protected static ?string $title = 'Kontak Madrasah';

    public function getSubheading(): ?string
    {
        return 'Kelola alamat, nomor WhatsApp, dan jam operasional layanan madrasah.';
    }
}
