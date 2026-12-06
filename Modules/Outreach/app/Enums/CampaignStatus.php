<?php

namespace Modules\Outreach\Enums;

use Modules\Core\Traits\EnumHelpers;

enum CampaignStatus: string
{
    use EnumHelpers;

    case Draft = 'draft';
    case Importing = 'importing';
    case Processing = 'processing';
    case ReadyForReview = 'ready_for_review';
    case Sending = 'sending';
    case Completed = 'completed';
    case Failed = 'failed';
    case Paused = 'paused';
    case Cancelled = 'cancelled';

    public function tone(): string
    {
        return match ($this) {
            self::Draft => 'neutral',
            self::Importing, self::Processing, self::Sending => 'blue',
            self::ReadyForReview => 'amber',
            self::Completed => 'lime',
            self::Failed, self::Cancelled => 'red',
            self::Paused => 'violet',
        };
    }

    /** Allowed next states, enforced by CampaignService. */
    public function transitions(): array
    {
        return match ($this) {
            self::Draft => [self::Importing, self::Processing, self::Cancelled],
            self::Importing => [self::Processing, self::Failed, self::Paused, self::Cancelled],
            self::Processing => [self::ReadyForReview, self::Completed, self::Failed, self::Paused, self::Cancelled, self::Sending],
            self::ReadyForReview => [self::Sending, self::Processing, self::Paused, self::Completed, self::Cancelled],
            self::Sending => [self::Completed, self::Failed, self::Paused, self::ReadyForReview, self::Cancelled],
            self::Paused => [self::Processing, self::Cancelled],
            self::Failed => [self::Processing, self::Cancelled],
            self::Completed => [self::Processing],
            self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->transitions(), true);
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Importing, self::Processing, self::Sending], true);
    }
}
