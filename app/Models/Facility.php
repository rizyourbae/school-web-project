<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $cacheKeys = [
        'facility.main',
        'facility.accent',
    ];

    protected $fillable = [
        'name',
        'category',
        'description',
        'image',
        'featured_type',
    ];

    public function scopeFeaturedType(Builder $query, string $type): Builder
    {
        return $query->where('featured_type', $type);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('assets/img/education/campus-1.webp');
    }
}
