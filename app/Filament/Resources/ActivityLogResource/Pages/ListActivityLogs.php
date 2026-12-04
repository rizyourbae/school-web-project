<?php

namespace App\Filament\Resources\ActivityLogResource\Pages;

use App\Filament\Resources\ActivityLogResource;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected static ?string $title = 'Audit Log Aktivitas Admin';

    public function getSubheading(): ?string
    {
        return 'Catatan perubahan data pada panel CMS untuk keperluan penelusuran.';
    }
}
