<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class ImageUploadOptimizer
{
    public static function saveAsWebp(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1600,
        int $quality = 80,
        string $disk = 'public',
    ): string {
        $directory = trim($directory, '/');
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slug = Str::slug($baseName) ?: 'image';
        $filename = "{$slug}-".Str::lower(Str::random(6)).'.webp';
        $path = "{$directory}/{$filename}";

        $encoded = ImageManager::gd()
            ->read($file->getRealPath())
            ->orient()
            ->scaleDown(width: $maxWidth)
            ->toWebp($quality);

        Storage::disk($disk)->put($path, (string) $encoded);

        return $path;
    }
}
