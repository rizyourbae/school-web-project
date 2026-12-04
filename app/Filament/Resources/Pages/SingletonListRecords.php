<?php

namespace App\Filament\Resources\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

abstract class SingletonListRecords extends ListRecords
{
    public function mount(): void
    {
        parent::mount();

        $record = static::getResource()::getModel()::query()->first();

        if ($record !== null) {
            $this->redirect(static::getResource()::getUrl('edit', ['record' => $record]), navigate: true);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Data Awal')
                ->icon('heroicon-o-plus')
                ->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
