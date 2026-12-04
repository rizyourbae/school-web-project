<?php

namespace App\Filament\Resources\FacilityStatResource\Pages;

use App\Filament\Resources\FacilityStatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFacilityStats extends ListRecords
{
    protected static string $resource = FacilityStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah')
                ->icon('heroicon-o-document-plus'),
        ];
    }

    protected static ?string $title = 'Statistik Fasilitas Madrasah';

    public function getSubheading(): ?string
    {
        return 'Silahkan kelola data sesuai keinginan';
    }
}
