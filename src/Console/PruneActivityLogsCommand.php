<?php

namespace GordeevPro\FilamentActivityLog\Console;

use GordeevPro\FilamentActivityLog\Models\ActivityLog;
use Illuminate\Console\Command;

class PruneActivityLogsCommand extends Command
{
    protected $signature = 'filament-activity-log:prune {--days= : Override configured retention days}';

    protected $description = 'Permanently delete activity log records older than the configured retention period';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('filament-activity-log.retention_days', 90));

        if ($days < 1) {
            $this->error('Retention days must be at least 1.');

            return self::FAILURE;
        }

        $modelClass = (string) config('filament-activity-log.model', ActivityLog::class);
        $cutoff = now()->subDays($days);
        $deleted = $modelClass::withTrashed()->where('created_at', '<', $cutoff)->forceDelete();

        $this->info("Pruned {$deleted} activity log record(s) older than {$days} day(s).");

        return self::SUCCESS;
    }
}
