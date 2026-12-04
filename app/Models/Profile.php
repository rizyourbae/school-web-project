<?php

namespace App\Models;

use App\Models\Concerns\ClearsPublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use ClearsPublicCache;
    use HasFactory;

    protected static array $cacheKeys = [
        'about.profile',
    ];

    protected $fillable = [
        // Bagian: Our Story
        'subjudul',
        'judul_besar',
        'deskripsi',
        // Bagian: gambar utama
        'gambar',
        // Bagian: Visi dan Misi
        'visi',
        'misi',
        // Bagian: Sambutan Kepala Madrasah
        'subjudul_sambutan',
        'judul_sambutan',
        'isi_sambutan',
        'foto_kepala',
        // Bagian: Sejarah (optional narasi umum)
        'sejarah_singkat',
    ];

    public function timelines(): HasMany
    {
        return $this->hasMany(Timeline::class)->orderBy('tahun');
    }
}
