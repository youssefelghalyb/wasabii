<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum ClientStatus: string
{
    use EnumHelpers;

    case Lead = 'lead';
    case Active = 'active';
    case Paused = 'paused';
    case Archived = 'archived';

    public function tone(): string
    {
        return match ($this) {
            self::Lead => 'amber',
            self::Active => 'olive',
            self::Paused => 'blue',
            self::Archived => 'neutral',
        };
    }
}
