<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\HandlesMediaCleanup;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KkmLeader extends Model
{
    use ClearsPublicCache;
    use HandlesMediaCleanup;
    use HasFactory;
    use LogsActivity;

    protected static array $mediaFields = [
        'foto',
    ];

    protected static array $cacheKeys = [
        'kkm.leaders',
    ];

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
    ];
}
