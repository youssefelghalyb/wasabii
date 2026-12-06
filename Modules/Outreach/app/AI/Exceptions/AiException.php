<?php

namespace Modules\Outreach\AI\Exceptions;

use RuntimeException;

/** Base class. $retryable tells queue jobs whether trying again can ever help. */
class AiException extends RuntimeException
{
    public bool $retryable = false;
}
