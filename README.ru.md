![Журнал действий для Filament 5 от Gordeev.Pro](docs/cover.jpg)

# Activity Log для Filament 5

Читаемый журнал аудита для Filament 5 с таблицей изменений «Было → Стало», трейтом `LogsActivity` для Eloquent-моделей, фиксацией событий входа и командой ротации старых записей.

**Filament 5** · Laravel 12/13 · PHP 8.4+ · Без лишних зависимостей · Apache-2.0 · [English documentation](README.md)

## Возможности

- Ресурс Filament 5 с выезжающей панелью просмотра и таблицей диффа «Было → Стало» вместо сырого JSON.
- Трейт `LogsActivity` для любой модели Eloquent (`created`, `updated`, `deleted`, `restored`).
- Автоматическая запись событий входа, выхода, неудачных попыток и блокировок (с подсветкой ошибок входа).
- Автоматическое исключение секретных полей (`password`, `remember_token`, `two_factor_secret`).
- Консольная команда очистки: `php artisan filament-activity-log:prune`.
- Переводы интерфейса: русский, английский и китайский (`zh_CN`).

## Установка

```sh
composer require gordeevpro/filament-activity-log
php artisan vendor:publish --tag=filament-activity-log-migrations
php artisan migrate
```

## Подключение

1. Зарегистрируйте `ActivityLogPlugin` в провайдере панели Filament:

```php
use GordeevPro\FilamentActivityLog\ActivityLogPlugin;

return $panel
    ->plugins([
        ActivityLogPlugin::make()
            ->navigationGroup('Система'),
    ]);
```

2. Добавьте трейт `LogsActivity` в нужные модели:

```php
use GordeevPro\FilamentActivityLog\Concerns\LogsActivity;

class Order extends Model
{
    use LogsActivity;
}
```

3. Добавьте ротацию в `routes/console.php`:

```php
Schedule::command('filament-activity-log:prune')->daily();
```

## Проверка

Измените запись модели с трейтом `LogsActivity`. Откройте журнал и сравните старые и новые значения полей.

## Поддержка проекта

[![Поддержать Gordeev.Pro на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C%20%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

## Лицензия

Apache License 2.0. Подробности в [LICENSE.md](LICENSE.md) и [NOTICE](NOTICE).
