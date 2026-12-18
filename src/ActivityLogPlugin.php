<?php

namespace GordeevPro\FilamentActivityLog;

use BackedEnum;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use GordeevPro\FilamentActivityLog\Models\ActivityLog;
use GordeevPro\FilamentActivityLog\Resources\ActivityLogResource;

class ActivityLogPlugin implements Plugin
{
    protected string|Closure|null $navigationGroup = null;

    protected string|Closure|null $navigationLabel = null;

    protected string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected ?int $navigationSort = null;

    protected ?Closure $authorizeUsing = null;

    protected ?Closure $causerUrlUsing = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        return filament(app(static::class)->getId());
    }

    public function getId(): string
    {
        return 'gordeevpro-filament-activity-log';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([ActivityLogResource::class]);
    }

    public function boot(Panel $panel): void {}

    public function navigationGroup(string|Closure|null $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function navigationLabel(string|Closure|null $label): static
    {
        $this->navigationLabel = $label;

        return $this;
    }

    public function navigationIcon(string|BackedEnum|null $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function authorizeUsing(?Closure $callback): static
    {
        $this->authorizeUsing = $callback;

        return $this;
    }

    public function causerUrlUsing(?Closure $callback): static
    {
        $this->causerUrlUsing = $callback;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup instanceof Closure ? ($this->navigationGroup)() : $this->navigationGroup;
    }

    public function getNavigationLabel(): string
    {
        $label = $this->navigationLabel instanceof Closure ? ($this->navigationLabel)() : $this->navigationLabel;

        return $label ?: __('filament-activity-log::activity-log.navigation_label');
    }

    public function getNavigationIcon(): string|BackedEnum|null
    {
        return $this->navigationIcon;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    public function isAuthorized(): bool
    {
        return $this->authorizeUsing !== null ? (bool) ($this->authorizeUsing)() : auth()->check();
    }

    public function resolveCauserUrl(ActivityLog $record): ?string
    {
        return $this->causerUrlUsing !== null ? ($this->causerUrlUsing)($record) : null;
    }
}
