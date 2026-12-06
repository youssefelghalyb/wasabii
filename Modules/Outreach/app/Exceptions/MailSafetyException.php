<?php

namespace Modules\Outreach\Exceptions;

use RuntimeException;

/** Thrown when sending would violate the local-test-only rules. Never retried automatically. */
class MailSafetyException extends RuntimeException {}
