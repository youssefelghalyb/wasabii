<?php

if (! function_exists('money')) {
    /** Format an amount using the configured billing currency. */
    function money(float|int|string|null $amount, bool $withSymbol = true): string
    {
        $formatted = number_format((float) $amount, 2);

        return $withSymbol ? config('core.currency.symbol', '$').$formatted : $formatted;
    }
}
