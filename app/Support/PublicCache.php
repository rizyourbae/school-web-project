<?php

namespace App\Support;

use App\Models\Event;
use App\Models\News;
use Illuminate\Support\Facades\Cache;
use Throwable;

class PublicCache
{
    /**
     * @var array<int, string>
     */
    private const STATIC_KEYS = [
        'home.beranda',
        'home.programs',
        'home.recent_news',
        'home.available_months',
        'home.events.month.all',
        'about.profile',
        'about.leaders',
        'contact.info',
        'staff.categories',
        'gallery.categories',
        'gallery.hero',
        'facility.main',
        'facility.accent',
        'facility.stats',
        'news.hero',
        'news.categories',
        'events.featured',
        'extracurriculars.active',
        'achievements.latest',
        'downloads.active',
        'spmb.brochures',
        'kkm.profile',
        'kkm.leaders',
        'kkm.news.latest',
        'kkm.events.latest',
        'sitemap.xml',
    ];

    public static function flushAll(): void
    {
        foreach (self::STATIC_KEYS as $key) {
            Cache::forget($key);
        }

        for ($month = 1; $month <= 12; $month++) {
            Cache::forget("home.events.month.{$month}");
        }

        try {
            News::query()->select(['id', 'slug'])->each(function (News $news): void {
                Cache::forget("news.detail.{$news->id}");
                if ($news->slug) {
                    Cache::forget("news.detail.slug.{$news->slug}");
                }
            });

            Event::query()->select(['id', 'slug'])->each(function (Event $event): void {
                Cache::forget("event.detail.{$event->id}");
                if ($event->slug) {
                    Cache::forget("event.detail.slug.{$event->slug}");
                }
            });
        } catch (Throwable) {
            // Ignore database errors when cache flush runs without an active database connection.
        }
    }
}
