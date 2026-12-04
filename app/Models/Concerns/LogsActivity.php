<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Throwable;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model): void {
            static::recordActivity($model, 'created', Arr::except($model->getAttributes(), ['password', 'remember_token', 'created_at', 'updated_at']));
        });

        static::updated(function (Model $model): void {
            $dirty = Arr::except($model->getChanges(), ['password', 'remember_token', 'updated_at']);
            if ($dirty === []) {
                return;
            }

            $diff = [];
            foreach ($dirty as $field => $newValue) {
                $diff[$field] = [
                    'old' => $model->getOriginal($field),
                    'new' => $newValue,
                ];
            }

            static::recordActivity($model, 'updated', $diff);
        });

        static::deleted(function (Model $model): void {
            static::recordActivity($model, 'deleted');
        });
    }

    /**
     * @param  array<string, mixed>|null  $changes
     */
    protected static function recordActivity(Model $model, string $action, ?array $changes = null): void
    {
        $user = Auth::user();
        if ($user === null) {
            return;
        }

        $label = $model->getAttribute('title')
            ?? $model->getAttribute('name')
            ?? $model->getAttribute('nama')
            ?? $model->getAttribute('judul_1')
            ?? $model->getAttribute('judul_besar')
            ?? $model->getAttribute('alamat')
            ?? '#'.$model->getKey();

        try {
            ActivityLog::query()->create([
                'user_id' => $user->getAuthIdentifier(),
                'user_name' => (string) ($user->getAttribute('name') ?? 'Admin'),
                'action' => $action,
                'subject_type' => class_basename($model),
                'subject_id' => $model->getKey(),
                'subject_label' => (string) $label,
                'changes' => $changes,
            ]);
        } catch (Throwable) {
            // Skip logging when activity_logs table is unavailable in isolated unit tests.
        }
    }
}
