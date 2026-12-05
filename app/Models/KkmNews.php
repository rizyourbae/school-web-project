<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KkmNews extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use HasUniqueSlug;
    use LogsActivity;

    protected $table = 'kkm_news';

    protected $fillable = [
        'title',
        'slug',
        'author',
        'category',
        'content',
        'image',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    protected static function slugFallbackPrefix(): string
    {
        return 'berita-kkm';
    }

    protected static function publicCacheKeys(Model $model): array
    {
        return [
            'kkm.news.latest',
            'sitemap.xml',
            "kkm.news.detail.{$model->getAttribute('slug')}",
        ];
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('date')->orderByDesc('id');
    }
}
