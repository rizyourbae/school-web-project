<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilityStat extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'facility.stats',
    ];

    protected $fillable = [
        'title',
        'value',
        'suffix',
        'subtitle',
    ];

    protected $casts = [
        'value' => 'integer',
    ];
}
