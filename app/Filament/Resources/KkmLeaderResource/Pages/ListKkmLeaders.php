<?php

namespace App\Filament\Resources\KkmLeaderResource\Pages;

use App\Filament\Resources\KkmLeaderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKkmLeaders extends ListRecords
{
    protected static string $resource = KkmLeaderResource::class;

    protected static ?string $title = 'Pengurus Inti KKM-MA';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Pengurus')->icon('heroicon-o-plus'),
        ];
    }
}
