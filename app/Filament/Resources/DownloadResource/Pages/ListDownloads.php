<?php

namespace App\Filament\Resources\DownloadResource\Pages;

use App\Filament\Resources\DownloadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDownloads extends ListRecords
{
    protected static string $resource = DownloadResource::class;

    protected static ?string $title = 'Pusat Unduhan Dokumen';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Upload Dokumen')->icon('heroicon-o-arrow-up-tray'),
        ];
    }
}
