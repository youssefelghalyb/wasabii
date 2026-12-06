<?php

namespace Modules\Outreach\Enums;

use Modules\Core\Traits\EnumHelpers;

enum EmailStatus: string
{
    use EnumHelpers;

    case None = 'none';
    case Draft = 'draft';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Sending = 'sending';
    case Sent = 'sent';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::None => 'Not generated',
            self::Draft => 'Awaiting review',
            self::Sent => 'Sent to test inbox',
            default => ucfirst($this->value),
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::None => 'neutral',
            self::Draft => 'amber',
            self::Approved => 'blue',
            self::Rejected => 'red',
            self::Sending => 'violet',
            self::Sent => 'lime',
            self::Failed => 'red',
        };
    }
}
