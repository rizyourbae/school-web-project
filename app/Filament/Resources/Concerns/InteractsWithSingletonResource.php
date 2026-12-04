<?php

namespace App\Filament\Resources\Concerns;

trait InteractsWithSingletonResource
{
    public static function canCreate(): bool
    {
        return static::getModel()::query()->count() === 0;
    }
}
