<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum ChangeRequestStatus: string
{
    use EnumHelpers;

    case Pending = 'pending';
    case Approved = 'approved';
    case InProgress = 'in_progress';
    case Done = 'done';
    case Rejected = 'rejected';

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Approved => 'blue',
            self::InProgress => 'olive',
            self::Done => 'lime',
            self::Rejected => 'red',
        };
    }
}
