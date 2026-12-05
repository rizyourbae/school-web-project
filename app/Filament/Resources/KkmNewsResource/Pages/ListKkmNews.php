<?php

namespace App\Filament\Resources\KkmNewsResource\Pages;

use App\Filament\Resources\KkmNewsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKkmNews extends ListRecords
{
    protected static string $resource = KkmNewsResource::class;

    protected static ?string $title = 'Berita KKM-MA';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tulis Berita')->icon('heroicon-o-plus'),
        ];
    }
}
