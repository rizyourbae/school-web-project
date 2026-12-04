<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (Model $model): void {
            $sourceField = static::slugSourceColumn();
            $sourceValue = (string) ($model->getAttribute($sourceField) ?? '');
            $currentSlug = (string) ($model->getAttribute('slug') ?? '');

            if ($currentSlug === '') {
                $currentSlug = $sourceValue;
            }

            $model->setAttribute(
                'slug',
                static::generateUniqueSlug($currentSlug, $model->getKey(), static::slugFallbackPrefix())
            );
        });
    }

    protected static function slugSourceColumn(): string
    {
        return 'title';
    }

    protected static function slugFallbackPrefix(): string
    {
        return 'item';
    }

    public static function generateUniqueSlug(string $value, mixed $ignoreId = null, string $prefix = 'item'): string
    {
        $base = Str::slug($value);

        if ($base === '' || ctype_digit($base)) {
            $base = Str::slug($prefix.'-'.($base !== '' ? $base : Str::random(6)));
        }

        $base = Str::limit($base, 180, '');
        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = Str::limit($base, 170, '').'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
