<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KkmTimeline extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'kkm.profile',
    ];

    protected $fillable = [
        'kkm_profile_id',
        'tahun',
        'deskripsi',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(KkmProfile::class, 'kkm_profile_id');
    }
}
