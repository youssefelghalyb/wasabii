<?php

namespace Modules\Outreach\Enums;

use Modules\Core\Traits\EnumHelpers;

/** Status of one pipeline stage (import / research / landing page) for a company. */
enum StageStatus: string
{
    use EnumHelpers;

    case Pending = 'pending';
    case Queued = 'queued';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';
    case Skipped = 'skipped';

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'neutral',
            self::Queued => 'blue',
            self::Processing => 'amber',
            self::Completed => 'lime',
            self::Failed => 'red',
            self::Skipped => 'neutral',
        };
    }
}
