<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leader extends Model
{
    use ClearsPublicCache;
    use HasFactory;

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
