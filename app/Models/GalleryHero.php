<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryHero extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;

    protected static array $cacheKeys = [
        'gallery.hero',
    ];

    protected $fillable = [
        'title',
        'subtitle',
        'image',
    ];
}
