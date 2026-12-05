<?php

namespace App\Filament\Resources\KkmLeaderResource\Pages;

use App\Filament\Resources\KkmLeaderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKkmLeader extends EditRecord
{
    protected static string $resource = KkmLeaderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
