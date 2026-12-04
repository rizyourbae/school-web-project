<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Timeline extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'about.profile',
    ];

    protected $fillable = [
        'profile_id',
        'tahun',
        'keterangan',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
