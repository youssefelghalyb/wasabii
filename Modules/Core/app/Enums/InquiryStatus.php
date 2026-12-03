<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum InquiryStatus: string
{
    use EnumHelpers;

    case New = 'new';
    case Read = 'read';
    case Replied = 'replied';
    case Archived = 'archived';

    public function tone(): string
    {
        return match ($this) {
            self::New => 'amber',
            self::Read => 'blue',
            self::Replied => 'lime',
            self::Archived => 'neutral',
        };
    }
}
