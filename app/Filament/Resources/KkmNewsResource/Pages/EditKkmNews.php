<?php

namespace App\Filament\Resources\KkmNewsResource\Pages;

use App\Filament\Resources\KkmNewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKkmNews extends EditRecord
{
    protected static string $resource = KkmNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view_public')
                ->label('Lihat di Website')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => route('kkm.berita.detail', $this->record), shouldOpenInNewTab: true),
            Actions\DeleteAction::make(),
        ];
    }
}
