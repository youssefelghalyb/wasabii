<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum ServiceType: string
{
    use EnumHelpers;

    case Software = 'software';
    case Studio = 'studio';
    case Both = 'both';

    public function tone(): string
    {
        return match ($this) {
            self::Software => 'olive',
            self::Studio => 'violet',
            self::Both => 'blue',
        };
    }
}
