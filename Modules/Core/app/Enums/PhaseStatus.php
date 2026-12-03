<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum PhaseStatus: string
{
    use EnumHelpers;

    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'neutral',
            self::InProgress => 'olive',
            self::Completed => 'lime',
        };
    }
}
