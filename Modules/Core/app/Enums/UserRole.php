<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum UserRole: string
{
    use EnumHelpers;

    case Admin = 'admin';
    case Team = 'team';
    case Client = 'client';

    public function isStaff(): bool
    {
        return $this !== self::Client;
    }

    public function homeRoute(): string
    {
        return $this->isStaff() ? 'admin.dashboard' : 'client.dashboard';
    }

    public function tone(): string
    {
        return match ($this) {
            self::Admin => 'olive',
            self::Team => 'blue',
            self::Client => 'neutral',
        };
    }
}
