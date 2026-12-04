<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $cacheKeys = [
        'achievements.latest',
    ];

    protected $fillable = [
        'title',
        'student_name',
        'level',
        'rank',
        'year',
        'organizer',
        'category',
        'image',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('year')->orderByDesc('id');
    }
}
