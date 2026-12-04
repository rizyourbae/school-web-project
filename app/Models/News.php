<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\HasPublicationStatus;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use HasPublicationStatus;
    use HasUniqueSlug;
    use LogsActivity;

    protected $table = 'news';

    protected $attributes = [
        'status' => self::STATUS_PUBLISHED,
    ];

    protected $fillable = [
        'title',
        'slug',
        'author',
        'date',
        'image',
        'category',
        'status',
        'published_at',
        'content',
    ];

    protected $casts = [
        'date' => 'date',
        'published_at' => 'datetime',
    ];

    protected static function slugFallbackPrefix(): string
    {
        return 'berita';
    }

    protected static function publicCacheKeys(Model $model): array
    {
        $keys = [
            'home.recent_news',
            'news.hero',
            'news.categories',
            'sitemap.xml',
            "news.detail.{$model->getKey()}",
        ];

        $slug = (string) ($model->getAttribute('slug') ?? '');
        if ($slug !== '') {
            $keys[] = "news.detail.slug.{$slug}";
        }

        $originalSlug = (string) ($model->getOriginal('slug') ?? '');
        if ($originalSlug !== '' && $originalSlug !== $slug) {
            $keys[] = "news.detail.slug.{$originalSlug}";
        }

        return $keys;
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('date')->orderByDesc('id');
    }
}
