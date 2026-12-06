<?php

namespace Modules\Outreach\AI\Exceptions;

/** AI processing switched off, or paused after the free-tier quota was exhausted. Never retried automatically. */
class AiDisabledException extends AiException {}
