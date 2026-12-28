<?php

namespace App\Models\Concerns;

use App\Models\Activity;
use Illuminate\Support\Arr;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            Activity::log('created', $model, [
                'new' => $model->loggableAttributes($model->getAttributes()),
            ]);
        });

        static::updated(function ($model) {
            $changes = $model->loggableAttributes($model->getChanges());

            // Sirf updated_at / deleted_at badla (jaise restore par) to log nahi
            if (empty($changes)) {
                return;
            }

            Activity::log('updated', $model, [
                'old' => Arr::only($model->getOriginal(), array_keys($changes)),
                'new' => $changes,
            ]);
        });

        static::deleted(function ($model) {
            $force = method_exists($model, 'isForceDeleting') && $model->isForceDeleting();

            Activity::log($force ? 'force_deleted' : 'deleted', $model);
        });

        // Sirf SoftDeletes wale models me (Product)
        if (method_exists(static::class, 'restored')) {
            static::restored(fn ($model) => Activity::log('restored', $model));
        }
    }

    public function loggableAttributes(array $attributes): array
    {
        return Arr::except($attributes, ['id', 'user_id', 'created_at', 'updated_at', 'deleted_at']);
    }

    public function activityLabel(): string
    {
        return (string) ($this->name ?? '#' . $this->getKey());
    }
}