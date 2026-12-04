<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\LogsActivity;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use HasPublicationStatus;
    use HasUniqueSlug;
    use LogsActivity;

    protected $attributes = [
        'status' => self::STATUS_PUBLISHED,
    ];

    protected $fillable = [
        'title',
        'slug',
        'title_schedule',
        'event_date',
        'event_time',
        'location',
        'status',
        'published_at',
        'content',
        'schedule',
        'image',
    ];

    protected $casts = [
        'schedule' => 'array',
        'event_date' => 'date',
        'published_at' => 'datetime',
    ];

    protected static function slugFallbackPrefix(): string
    {
        return 'kegiatan';
    }

    protected static function publicCacheKeys(Model $model): array
    {
        $keys = [
            'home.available_months',
            'home.events.month.all',
            'events.featured',
            'sitemap.xml',
            "event.detail.{$model->getKey()}",
        ];

        $slug = (string) ($model->getAttribute('slug') ?? '');
        if ($slug !== '') {
            $keys[] = "event.detail.slug.{$slug}";
        }

        $originalSlug = (string) ($model->getOriginal('slug') ?? '');
        if ($originalSlug !== '' && $originalSlug !== $slug) {
            $keys[] = "event.detail.slug.{$originalSlug}";
        }

        for ($month = 1; $month <= 12; $month++) {
            $keys[] = "home.events.month.{$month}";
        }

        return $keys;
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('event_date')->orderByDesc('id');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('event_date', '>=', today());
    }

    public function scopeInMonth(Builder $query, int $year, int $month): Builder
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        return $query->whereBetween('event_date', [
            $start->toDateString(),
            $end->toDateString(),
        ]);
    }
}
