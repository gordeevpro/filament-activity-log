![Activity Log for Filament 5 by Gordeev.Pro](docs/cover.jpg)

# Activity Log for Filament

Human-readable audit log for Filament 5 with slide-over `Old → New` diff tables, a drop-in Eloquent `LogsActivity` trait, authentication event tracking, and scheduled log pruning.

**Filament 5** · Laravel 12/13 · PHP 8.4+ · Zero extra dependencies · Apache-2.0 · [Русская инструкция](README.ru.md)

## Features

- Read-only Filament 5 resource with slide-over detail modal showing a structured `Before → After` changes table instead of raw JSON.
- Drop-in `LogsActivity` trait for any Eloquent model (`created`, `updated`, `deleted`, `restored`).
- Automatic tracking of Laravel authentication events (`Login`, `Logout`, `Failed`, `Lockout`) with red row highlighting for failed logins and lockouts.
- Secret redaction (`password`, `remember_token`, `two_factor_secret`) built in.
- Scheduled rotation command: `php artisan filament-activity-log:prune`.
- Ships with English, Russian, and Simplified Chinese translations.

## Installation

```sh
composer require gordeevpro/filament-activity-log
php artisan vendor:publish --tag=filament-activity-log-migrations
php artisan migrate
```

## Setup

1. Register `ActivityLogPlugin` in your Filament panel provider:

```php
use GordeevPro\FilamentActivityLog\ActivityLogPlugin;

return $panel
    ->plugins([
        ActivityLogPlugin::make()
            ->navigationGroup('System'),
    ]);
```

2. Add the `LogsActivity` trait to any Eloquent model you want to audit:

```php
use GordeevPro\FilamentActivityLog\Concerns\LogsActivity;

class Order extends Model
{
    use LogsActivity;
}
```

3. Schedule periodic pruning in `routes/console.php`:

```php
Schedule::command('filament-activity-log:prune')->daily();
```

## Verification

Update a record that uses `LogsActivity`. Open the activity log and compare the old and new field values.

## Support

If this package saves your team time, you can support ongoing maintenance of our open-source Filament 5 packages:

[![Support Gordeev.Pro on Boosty](https://img.shields.io/badge/Support%20on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

## License

Apache License 2.0. See [LICENSE.md](LICENSE.md) and [NOTICE](NOTICE).
