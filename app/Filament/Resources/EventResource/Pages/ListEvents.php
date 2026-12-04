<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use App\Models\Event;
use Filament\Actions\CreateAction;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;

    protected static ?string $title = 'Daftar Kegiatan Madrasah';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah')
                ->icon('heroicon-o-document-plus'),
        ];
    }

    public function getSubheading(): ?string
    {
        return 'Kelola jadwal agenda kegiatan dan pengumuman acara madrasah.';
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
                ->badge(Event::query()->count()),
            'mendatang' => Tab::make('Mendatang')
                ->badge(Event::query()->upcoming()->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->upcoming()),
            'lewat' => Tab::make('Sudah Lewat')
                ->badge(Event::query()->where('event_date', '<', today())->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('event_date', '<', today())),
            'draft' => Tab::make('Draft')
                ->badge(Event::query()->draft()->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->draft()),
        ];
    }
}
