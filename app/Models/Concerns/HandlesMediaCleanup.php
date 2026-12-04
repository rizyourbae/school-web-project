<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

trait HandlesMediaCleanup
{
    public static function bootHandlesMediaCleanup(): void
    {
        static::updating(function (Model $model): void {
            foreach (static::mediaFields() as $field) {
                if (! $model->isDirty($field)) {
                    continue;
                }

                $original = $model->getOriginal($field);
                $current = $model->getAttribute($field);

                if (is_string($original) && $original !== '' && $original !== $current) {
                    static::deleteMediaFile($original);
                }
            }
        });

        static::deleted(function (Model $model): void {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            foreach (static::mediaFields() as $field) {
                $path = $model->getAttribute($field);

                if (is_string($path) && $path !== '') {
                    static::deleteMediaFile($path);
                }
            }
        });
    }

    /**
     * @return array<int, string>
     */
    protected static function mediaFields(): array
    {
        return property_exists(static::class, 'mediaFields')
            ? static::$mediaFields
            : ['image'];
    }

    protected static function mediaDisk(): string
    {
        return 'public';
    }

    protected static function deleteMediaFile(string $path): void
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $disk = Storage::disk(static::mediaDisk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
