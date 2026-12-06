<?php

namespace Modules\Outreach\Support;

/** Spreadsheet formula-injection protection (CSV/XLSX): neutralise cells that start with =, +, -, @, TAB or CR. */
class CellSanitizer
{
    public static function clean(mixed $value, int $max = 1000): ?string
    {
        if ($value === null) {
            return null;
        }
        $v = is_bool($value) ? ($value ? 'TRUE' : 'FALSE') : (string) $value;
        $v = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '');
        if ($v === '') {
            return null;
        }
        $v = self::neutralise($v);

        return mb_substr($v, 0, $max);
    }

    /** Prefix a single quote so spreadsheet apps treat the cell as text, never as a formula. */
    public static function neutralise(string $v): string
    {
        return $v !== '' && str_contains("=+-@\t\r", $v[0]) ? "'".$v : $v;
    }
}
