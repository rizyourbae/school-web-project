<?php

namespace App\Filament\Resources\KkmEventResource\Pages;

use App\Filament\Resources\KkmEventResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKkmEvents extends ListRecords
{
    protected static string $resource = KkmEventResource::class;

    protected static ?string $title = 'Kegiatan KKM-MA';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Kegiatan')->icon('heroicon-o-plus'),
        ];
    }
}
