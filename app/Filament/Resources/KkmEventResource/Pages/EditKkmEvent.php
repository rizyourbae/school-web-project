<?php

namespace App\Filament\Resources\KkmEventResource\Pages;

use App\Filament\Resources\KkmEventResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKkmEvent extends EditRecord
{
    protected static string $resource = KkmEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view_public')
                ->label('Lihat di Website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => route('kkm.kegiatan.detail', $this->record), shouldOpenInNewTab: true),
            Actions\DeleteAction::make(),
        ];
    }
}
