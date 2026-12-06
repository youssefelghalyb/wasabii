<?php

namespace Modules\Outreach\AI\Exceptions;

/** Temporary 429 / concurrency limit. Retry after $retryAfter seconds. */
class AiRateLimitedException extends AiException
{
    public bool $retryable = true;

    public function __construct(string $message = 'Rate limited', public int $retryAfter = 30)
    {
        parent::__construct($message);
    }
}
