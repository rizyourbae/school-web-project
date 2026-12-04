<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $mediaFields = [
        'header',
    ];

    protected static array $cacheKeys = [
        'home.beranda',
    ];

    protected $attributes = [
        'announcement_active' => false,
    ];

    protected $fillable = [
        'header',
        'judul_1',
        'judul_2',
        'keterangan_1',
        'keterangan_2',
        'keterangan_3',
        'keterangan_4',
        'visi_depan',
        'misi_depan',
        'nilai_depan',
        'announcement_active',
        'announcement_title',
        'announcement_text',
        'announcement_url',
        'announcement_label',
    ];

    protected $casts = [
        'announcement_active' => 'boolean',
    ];
}
