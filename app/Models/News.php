<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use ClearsPublicCache;
    use HasFactory;
    use HasUniqueSlug;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'slug',
        'author',
        'date',
        'image',
        'category',
        'content',
    ];

    protected $casts = [
        'date' => 'date',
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
