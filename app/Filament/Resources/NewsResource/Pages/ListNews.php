<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use App\Models\News;
use Filament\Actions\CreateAction;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListNews extends ListRecords
{
    protected static string $resource = NewsResource::class;

    protected static ?string $title = 'Daftar Berita Madrasah';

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
        return 'Kelola artikel, pengumuman, dan publikasi berita resmi madrasah.';
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua')
                ->badge(News::query()->count()),
            'terbit' => Tab::make('Terbit')
                ->badge(News::query()->published()->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->published()),
            'draft' => Tab::make('Draft')
                ->badge(News::query()->draft()->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->draft()),
        ];
    }
}
