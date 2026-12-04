<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $mediaFields = [
        'gambar',
        'foto_kepala',
    ];

    protected static array $cacheKeys = [
        'about.profile',
    ];

    protected $fillable = [
        'subjudul',
        'judul_besar',
        'deskripsi',
        'gambar',
        'visi',
        'misi',
        'subjudul_sambutan',
        'judul_sambutan',
        'isi_sambutan',
        'foto_kepala',
        'sejarah_singkat',
    ];

    public function timelines(): HasMany
    {
        return $this->hasMany(Timeline::class)->orderBy('tahun');
    }
}
