<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KkmProfile extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $mediaFields = [
        'gambar_sejarah',
    ];

    protected static array $cacheKeys = [
        'kkm.profile',
    ];

    protected $attributes = [
        'show_sambutan' => true,
        'show_visi_misi' => true,
        'show_sejarah' => true,
        'show_pimpinan' => true,
    ];

    protected $fillable = [
        'sambutan',
        'show_sambutan',
        'visi',
        'misi',
        'show_visi_misi',
        'gambar_sejarah',
        'show_sejarah',
        'show_pimpinan',
    ];

    protected $casts = [
        'show_sambutan' => 'boolean',
        'show_visi_misi' => 'boolean',
        'show_sejarah' => 'boolean',
        'show_pimpinan' => 'boolean',
    ];

    public function timelines(): HasMany
    {
        return $this->hasMany(KkmTimeline::class)->orderBy('tahun');
    }
}
