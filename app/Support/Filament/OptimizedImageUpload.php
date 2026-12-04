<?php

namespace App\Support\Filament;

use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class OptimizedImageUpload
{
    public static function make(
        string $name,
        string $directory,
        int $maxWidth = 1600,
        int $maxSizeKb = 5120,
        ?string $recommendedRatio = null,
    ): FileUpload {
        $ratioNote = $recommendedRatio ? "Rekomendasi rasio {$recommendedRatio}. " : '';

        return FileUpload::make($name)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->imageEditor()
            ->imagePreviewHeight('150')
            ->maxSize($maxSizeKb)
            ->helperText("{$ratioNote}Otomatis dikonversi ke WebP (maks. ".round($maxSizeKb / 1024).' MB).')
            ->saveUploadedFileUsing(
                fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp(
                    $file,
                    $directory,
                    maxWidth: $maxWidth,
                )
            );
    }
}
