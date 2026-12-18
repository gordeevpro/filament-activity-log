<?php

namespace GordeevPro\FilamentActivityLog\Models;

use GordeevPro\FilamentActivityLog\Enums\ActivityEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActivityLog extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public function getTable(): string
    {
        return (string) config('filament-activity-log.table', 'activity_logs');
    }

    protected function casts(): array
    {
        return [
            'event' => ActivityEvent::class,
            'properties' => 'array',
        ];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function causer(): MorphTo
    {
        return $this->morphTo();
    }

    public function causerLabel(): string
    {
        $causer = $this->causer;

        if ($causer === null) {
            return '—';
        }

        $name = $causer->getAttribute('name');
        $name = is_array($name) ? (reset($name) ?: null) : $name;
        $email = $causer->getAttribute('email');

        return trim(($name ?? '') . ($email ? ' <' . $email . '>' : '')) ?: '#' . $causer->getKey();
    }

    public function subjectLabel(): string
    {
        if ($this->subject_type === null) {
            return '—';
        }

        return class_basename($this->subject_type) . ' #' . $this->subject_id;
    }

    public function changes(): array
    {
        $properties = is_array($this->properties) ? $this->properties : [];
        $new = is_array($properties['attributes'] ?? null) ? $properties['attributes'] : [];
        $old = is_array($properties['old'] ?? null) ? $properties['old'] : [];
        $rows = [];

        foreach (array_unique([...array_keys($old), ...array_keys($new)]) as $key) {
            $rows[] = [
                'field' => (string) $key,
                'old' => self::display($old[$key] ?? null),
                'new' => self::display($new[$key] ?? null),
            ];
        }

        return $rows;
    }

    public function readableProperties(): ?string
    {
        if (! is_array($this->properties) || $this->properties === []) {
            return null;
        }

        return json_encode(self::decodeDeep($this->properties), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?: null;
    }

    public static function display(mixed $value): string
    {
        $value = self::decodeDeep($value);

        return match (true) {
            $value === null => '—',
            is_bool($value) => $value ? 'true' : 'false',
            is_array($value) => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]',
            default => (string) $value,
        };
    }

    private static function decodeDeep(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(fn ($item) => self::decodeDeep($item), $value);
        }

        for ($depth = 0; is_string($value) && $depth < 3; $depth++) {
            $decoded = json_decode($value, true);

            if (! is_array($decoded)) {
                break;
            }

            $value = $decoded;
        }

        return $value;
    }
}
