<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'author',
        'date',
        'image',
        'category',
        'content',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    protected static function publicCacheKeys(Model $model): array
    {
        return [
            'home.recent_news',
            'news.hero',
            'news.categories',
            "news.detail.{$model->getKey()}",
        ];
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('date')->orderByDesc('id');
    }
}
