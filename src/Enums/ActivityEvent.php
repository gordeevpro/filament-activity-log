<?php

namespace GordeevPro\FilamentActivityLog\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum ActivityEvent: string implements HasColor, HasIcon, HasLabel
{
    case Created = 'created';
    case Updated = 'updated';
    case Deleted = 'deleted';
    case Restored = 'restored';
    case Login = 'login';
    case Logout = 'logout';
    case FailedLogin = 'failed_login';
    case Lockout = 'lockout';
    case Custom = 'custom';

    public function getLabel(): string
    {
        return __('filament-activity-log::activity-log.events.' . $this->value);
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Created, self::Restored, self::Login => 'success',
            self::Updated => 'info',
            self::Deleted, self::FailedLogin, self::Lockout => 'danger',
            self::Logout, self::Custom => 'gray',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::Created => Heroicon::OutlinedPlusCircle,
            self::Updated => Heroicon::OutlinedPencilSquare,
            self::Deleted => Heroicon::OutlinedTrash,
            self::Restored => Heroicon::OutlinedArrowUturnLeft,
            self::Login => Heroicon::OutlinedArrowRightEndOnRectangle,
            self::Logout => Heroicon::OutlinedArrowLeftStartOnRectangle,
            self::FailedLogin, self::Lockout => Heroicon::OutlinedShieldExclamation,
            self::Custom => Heroicon::OutlinedBolt,
        };
    }
}
