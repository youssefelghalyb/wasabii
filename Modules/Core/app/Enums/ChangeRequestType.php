<?php

namespace Modules\Core\Enums;

use Modules\Core\Traits\EnumHelpers;

enum ChangeRequestType: string
{
    use EnumHelpers;

    case Update = 'update';
    case Change = 'change';
    case Bug = 'bug';
    case Question = 'question';

    public function label(): string
    {
        return match ($this) {
            self::Update => 'Update request',
            self::Change => 'Scope change',
            self::Bug => 'Issue / bug',
            self::Question => 'Question',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Update => 'olive',
            self::Change => 'amber',
            self::Bug => 'red',
            self::Question => 'blue',
        };
    }
}
