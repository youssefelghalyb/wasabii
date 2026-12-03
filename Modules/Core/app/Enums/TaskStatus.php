<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum TaskStatus: string
{
    use EnumHelpers;

    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Review = 'review';
    case Done = 'done';

    public function tone(): string
    {
        return match ($this) {
            self::Todo => 'neutral',
            self::InProgress => 'olive',
            self::Review => 'amber',
            self::Done => 'lime',
        };
    }
}
