<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum ProjectStatus: string
{
    use EnumHelpers;

    case Planning = 'planning';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function tone(): string
    {
        return match ($this) {
            self::Planning => 'amber',
            self::Active => 'olive',
            self::OnHold => 'blue',
            self::Completed => 'lime',
            self::Cancelled => 'red',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Planning, self::Active, self::OnHold], true);
    }
}
