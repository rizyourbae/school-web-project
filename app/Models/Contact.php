<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'contact.info',
    ];

    protected $fillable = [
        'alamat',
        'no_hp',
        'ket_1',
        'ket_2',
    ];
}
