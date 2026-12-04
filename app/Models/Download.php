<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $mediaFields = [
        'file_path',
    ];

    protected static array $cacheKeys = [
        'downloads.active',
        'spmb.brochures',
    ];

    protected $attributes = [
        'download_count' => 0,
        'is_active' => true,
    ];

    protected $fillable = [
        'title',
        'category',
        'description',
        'file_path',
        'file_size',
        'download_count',
        'is_active',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'download_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes <= 0) {
            return '-';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    }
}
