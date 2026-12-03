<?php

namespace Modules\Core\Traits;

use Illuminate\Support\Str;

/**
 * Shared helpers for backed enums: labels, select options and badge tones.
 */
trait EnumHelpers
{
    public function label(): string
    {
        return Str::headline($this->value);
    }

    /** Badge tone: neutral|olive|lime|amber|red|blue|violet */
    public function tone(): string
    {
        return 'neutral';
    }

    /** @return array<string, string> value => label */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $c) => [$c->value => $c->label()])->all();
    }

    /** @return string[] */
    public static function values(): array
    {
        return array_map(fn (self $c) => $c->value, self::cases());
    }
}
