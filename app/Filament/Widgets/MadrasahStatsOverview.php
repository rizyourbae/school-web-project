<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MadrasahStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $publishedNews = News::query()->published()->count();
        $draftNews = News::query()->draft()->count();
        $upcomingEvents = Event::query()->published()->upcoming()->count();
        $monthEvents = Event::query()->published()->inMonth(now()->year, now()->month)->count();
        $teachersCount = Teacher::query()->count();
        $galleryCount = Gallery::query()->count();
        $facilityCount = Facility::query()->count();

        return [
            Stat::make('Berita Terbit', (string) $publishedNews)
                ->description($draftNews > 0 ? "{$draftNews} berita masih draft" : 'Semua berita telah terbit')
                ->descriptionIcon('heroicon-o-newspaper')
                ->color('success'),
            Stat::make('Agenda Mendatang', (string) $upcomingEvents)
                ->description("{$monthEvents} kegiatan pada bulan ini")
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('warning'),
            Stat::make('Guru & Staff', (string) $teachersCount)
                ->description('Tenaga pendidik & kependidikan')
                ->descriptionIcon('heroicon-o-users')
                ->color('info'),
            Stat::make('Galeri & Fasilitas', (string) ($galleryCount + $facilityCount))
                ->description("{$galleryCount} foto galeri • {$facilityCount} fasilitas")
                ->descriptionIcon('heroicon-o-photo')
                ->color('primary'),
        ];
    }
}
