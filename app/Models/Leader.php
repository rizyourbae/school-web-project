<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $mediaFields = [
        'foto',
    ];

    protected static array $cacheKeys = [
        'about.leaders',
    ];

    protected $fillable = [
        'nama',
        'jenis_guru',
        'foto',
        'jabatan',
    ];
}
