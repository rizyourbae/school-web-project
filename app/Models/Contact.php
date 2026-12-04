<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use ClearsPublicCache;
    use HasFactory;
    use LogsActivity;

    protected static array $cacheKeys = [
        'contact.info',
    ];

    protected $fillable = [
        'alamat',
        'no_hp',
        'ket_1',
        'ket_2',
    ];

    public function getWhatsappPhoneAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->no_hp ?? ''));
        if ($digits === '') {
            return '628115817272';
        }

        return str_starts_with($digits, '0')
            ? '62'.substr($digits, 1)
            : $digits;
    }
}
