<?php

namespace GordeevPro\FilamentActivityLog\Support;

use GordeevPro\FilamentActivityLog\Enums\ActivityEvent;
use GordeevPro\FilamentActivityLog\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ActivityLogger
{
    public static function record(
        ActivityEvent $event,
        ?string $description = null,
        ?Model $subject = null,
        ?Model $causer = null,
        array $properties = [],
        string $logName = 'default',
    ): ?ActivityLog {
        $table = (string) config('filament-activity-log.table', 'activity_logs');

        try {
            if (! Schema::hasTable($table)) {
                return null;
            }

            $modelClass = (string) config('filament-activity-log.model', ActivityLog::class);
            $actor = $causer ?? auth()->user();
            $request = app()->bound('request') ? request() : null;

            return $modelClass::query()->create([
                'log_name' => $logName,
                'event' => $event,
                'description' => $description,
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject?->getKey(),
                'causer_type' => $actor instanceof Model ? $actor->getMorphClass() : null,
                'causer_id' => $actor instanceof Model ? $actor->getKey() : null,
                'properties' => self::sanitizeProperties($properties),
                'ip' => $request?->ip(),
                'host' => $request?->getHost(),
                'user_agent' => $request?->userAgent(),
                'referrer' => $request?->headers->get('referer'),
            ]);
        } catch (Throwable) {
            return null;
        }
    }

    public static function sanitizeProperties(array $properties): array
    {
        $ignored = array_map('strtolower', (array) config('filament-activity-log.ignored_attributes', []));
        $clean = [];

        foreach ($properties as $key => $value) {
            if (in_array(strtolower((string) $key), $ignored, true)) {
                continue;
            }

            $clean[$key] = is_array($value) ? self::sanitizeProperties($value) : $value;
        }

        return $clean;
    }
}
