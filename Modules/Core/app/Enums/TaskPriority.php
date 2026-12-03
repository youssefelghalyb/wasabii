<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum TaskPriority: string
{
    use EnumHelpers;

    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Urgent = 'urgent';

    public function tone(): string
    {
        return match ($this) {
            self::Low => 'neutral',
            self::Medium => 'blue',
            self::High => 'amber',
            self::Urgent => 'red',
        };
    }
}
