<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\EventResource;
use App\Models\Event;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingEventsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Agenda Kegiatan Mendatang';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()
                    ->upcoming()
                    ->orderBy('event_date')
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('title')
                    ->label('Kegiatan')
                    ->limit(32)
                    ->description(fn (Event $record): string => $record->location ?: '-'),
                TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->description(fn (Event $record): string => $record->event_time ?: 'Waktu belum diisi'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === Event::STATUS_PUBLISHED ? 'Terbit' : 'Draft')
                    ->color(fn (string $state): string => $state === Event::STATUS_PUBLISHED ? 'success' : 'gray'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Event $record): string => EventResource::getUrl('edit', ['record' => $record])),
            ])
            ->emptyStateHeading('Belum ada agenda mendatang')
            ->emptyStateDescription('Tambahkan agenda kegiatan baru agar tampil di kalender publik.');
    }
}
