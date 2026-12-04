<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'home.programs',
    ];

    protected $fillable = [
        'name',
        'type',
        'badge',
        'description',
        'image',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
