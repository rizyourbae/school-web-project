<?php

namespace App\Filament\Resources\AchievementResource\Pages;

use App\Filament\Resources\AchievementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAchievements extends ListRecords
{
    protected static string $resource = AchievementResource::class;

    protected static ?string $title = 'Daftar Prestasi Siswa';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Prestasi')->icon('heroicon-o-plus'),
        ];
    }
}
