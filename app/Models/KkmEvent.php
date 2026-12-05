<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KkmEvent extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use HasUniqueSlug;
    use LogsActivity;

    protected $table = 'kkm_events';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'schedule',
        'image',
        'event_date',
        'event_time',
        'location',
    ];

    protected $casts = [
        'schedule' => 'array',
        'event_date' => 'date',
    ];

    protected static function slugFallbackPrefix(): string
    {
        return 'kegiatan-kkm';
    }

    protected static function publicCacheKeys(Model $model): array
    {
        return [
            'kkm.events.latest',
            'sitemap.xml',
            "kkm.event.detail.{$model->getAttribute('slug')}",
        ];
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('event_date')->orderByDesc('id');
    }
}
