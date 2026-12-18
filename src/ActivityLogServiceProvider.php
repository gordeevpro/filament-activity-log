<?php

namespace GordeevPro\FilamentActivityLog;

use GordeevPro\FilamentActivityLog\Console\PruneActivityLogsCommand;
use GordeevPro\FilamentActivityLog\Enums\ActivityEvent;
use GordeevPro\FilamentActivityLog\Support\ActivityLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class ActivityLogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/filament-activity-log.php', 'filament-activity-log');
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'filament-activity-log');

        if ($this->app->runningInConsole()) {
            $this->commands([PruneActivityLogsCommand::class]);

            $this->publishes([
                __DIR__ . '/../config/filament-activity-log.php' => config_path('filament-activity-log.php'),
            ], 'filament-activity-log-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/create_activity_logs_table.php.stub' => database_path('migrations/' . date('Y_m_d_His') . '_create_activity_logs_table.php'),
            ], 'filament-activity-log-migrations');

            $this->publishes([
                __DIR__ . '/../resources/lang' => $this->app->langPath('vendor/filament-activity-log'),
            ], 'filament-activity-log-translations');
        }

        if ((bool) config('filament-activity-log.log_auth_events', true)) {
            $this->registerAuthListeners();
        }
    }

    private function registerAuthListeners(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            ActivityLogger::record(
                event: ActivityEvent::Login,
                description: 'User signed in',
                causer: $event->user instanceof Model ? $event->user : null,
                properties: ['guard' => $event->guard],
                logName: 'auth',
            );
        });

        Event::listen(Logout::class, function (Logout $event): void {
            ActivityLogger::record(
                event: ActivityEvent::Logout,
                description: 'User signed out',
                causer: $event->user instanceof Model ? $event->user : null,
                properties: ['guard' => $event->guard],
                logName: 'auth',
            );
        });

        Event::listen(Failed::class, function (Failed $event): void {
            $credentials = collect($event->credentials)
                ->reject(fn ($value, $key): bool => str_contains(strtolower((string) $key), 'password'))
                ->all();

            ActivityLogger::record(
                event: ActivityEvent::FailedLogin,
                description: 'Failed authentication attempt',
                causer: $event->user instanceof Model ? $event->user : null,
                properties: ['guard' => $event->guard, 'credentials' => $credentials],
                logName: 'auth',
            );
        });

        Event::listen(Lockout::class, function (Lockout $event): void {
            ActivityLogger::record(
                event: ActivityEvent::Lockout,
                description: 'Authentication lockout triggered',
                logName: 'auth',
            );
        });
    }
}
