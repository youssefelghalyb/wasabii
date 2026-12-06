<?php

namespace Modules\Outreach\AI\Exceptions;

/** Daily quota (configured limit or provider limit) is used up. Do not retry until the quota resets. */
class AiQuotaExhaustedException extends AiException {}
