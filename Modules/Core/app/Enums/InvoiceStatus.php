<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum InvoiceStatus: string
{
    use EnumHelpers;

    case Draft = 'draft';
    case Sent = 'sent';
    case Partial = 'partial';
    case Paid = 'paid';
    case Overdue = 'overdue';
    case Cancelled = 'cancelled';

    public function tone(): string
    {
        return match ($this) {
            self::Draft => 'neutral',
            self::Sent => 'blue',
            self::Partial => 'amber',
            self::Paid => 'lime',
            self::Overdue => 'red',
            self::Cancelled => 'neutral',
        };
    }

    public function isPayable(): bool
    {
        return in_array($this, [self::Sent, self::Partial, self::Overdue], true);
    }
}
