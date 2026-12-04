<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'home.beranda',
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
    ];
}
