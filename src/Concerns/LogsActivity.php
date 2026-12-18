<?php

namespace GordeevPro\FilamentActivityLog\Concerns;

use GordeevPro\FilamentActivityLog\Enums\ActivityEvent;
use GordeevPro\FilamentActivityLog\Support\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model): void {
            ActivityLogger::record(
                event: ActivityEvent::Created,
                description: class_basename($model) . ' created',
                subject: $model,
                properties: ['attributes' => $model->getAttributes()],
                logName: 'models',
            );
        });

        static::updated(function (Model $model): void {
            $changes = $model->getChanges();
            $old = array_intersect_key($model->getOriginal(), $changes);
            $sanitizedNew = ActivityLogger::sanitizeProperties($changes);
            $sanitizedOld = ActivityLogger::sanitizeProperties($old);

            if ($sanitizedNew === []) {
                return;
            }

            ActivityLogger::record(
                event: ActivityEvent::Updated,
                description: class_basename($model) . ' updated',
                subject: $model,
                properties: ['old' => $sanitizedOld, 'attributes' => $sanitizedNew],
                logName: 'models',
            );
        });

        static::deleted(function (Model $model): void {
            ActivityLogger::record(
                event: ActivityEvent::Deleted,
                description: class_basename($model) . ' deleted',
                subject: $model,
                properties: ['old' => $model->getOriginal()],
                logName: 'models',
            );
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function (Model $model): void {
                ActivityLogger::record(
                    event: ActivityEvent::Restored,
                    description: class_basename($model) . ' restored',
                    subject: $model,
                    logName: 'models',
                );
            });
        }
    }
}
