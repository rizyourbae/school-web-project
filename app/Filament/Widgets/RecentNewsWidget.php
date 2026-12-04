<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\NewsResource;
use App\Models\News;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentNewsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Berita Terakhir';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                News::query()
                    ->latestPublished()
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->limit(34)
                    ->description(fn (News $record): string => $record->category ?: 'Tanpa kategori'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === News::STATUS_PUBLISHED ? 'Terbit' : 'Draft')
                    ->color(fn (string $state): string => $state === News::STATUS_PUBLISHED ? 'success' : 'gray'),
                IconColumn::make('image')
                    ->label('Sampul')
                    ->state(fn (News $record): bool => filled($record->image))
                    ->boolean()
                    ->tooltip(fn (News $record): string => filled($record->image) ? 'Gambar sampul terisi' : 'Belum ada gambar sampul'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (News $record): string => NewsResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateHeading('Belum ada berita')
            ->emptyStateDescription('Mulai tulis berita pertama untuk tampil di portal madrasah.');
    }
}
