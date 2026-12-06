<?php

namespace Modules\Outreach\Enums;

use Modules\Core\Traits\EnumHelpers;

enum PageStatus: string
{
    use EnumHelpers;

    case Draft = 'draft';
    case Approved = 'approved';
    case Failed = 'failed';

    public function tone(): string
    {
        return match ($this) {
            self::Draft => 'amber',
            self::Approved => 'lime',
            self::Failed => 'red',
        };
    }
}
