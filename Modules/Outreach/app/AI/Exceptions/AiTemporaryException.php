<?php

namespace Modules\Outreach\AI\Exceptions;

/** Timeouts and 5xx responses: retry with exponential backoff. */
class AiTemporaryException extends AiException
{
    public bool $retryable = true;
}
