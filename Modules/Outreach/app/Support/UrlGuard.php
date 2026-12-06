<?php

namespace Modules\Outreach\Support;

/** URL / domain normalisation and SSRF checks. */
class UrlGuard
{
    /** Normalise user-entered website to https://host (lowercase, no www/path noise kept). Returns null if unusable. */
    public static function normalizeWebsite(?string $input): ?string
    {
        $input = trim((string) $input);
        if ($input === '') {
            return null;
        }
        if (! preg_match('#^[a-z][a-z0-9+.-]*://#i', $input)) {
            $input = 'https://'.$input;
        }
        $parts = parse_url($input);
        if (! $parts || empty($parts['host']) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }
        $host = strtolower(rtrim($parts['host'], '.'));
        if (! self::looksLikeDomain($host)) {
            return null;
        }
        $path = rtrim($parts['path'] ?? '', '/');

        return strtolower($parts['scheme']).'://'.$host.(isset($parts['port']) ? ':'.$parts['port'] : '').$path;
    }

    public static function domain(?string $website): ?string
    {
        $url = self::normalizeWebsite($website);
        if (! $url) {
            return null;
        }
        $host = parse_url($url, PHP_URL_HOST);

        return $host ? preg_replace('/^www\./', '', $host) : null;
    }

    public static function looksLikeDomain(string $host): bool
    {
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return true; // allowed syntactically; blocked later by isPublicHost
        }

        return (bool) preg_match('/^(?=.{1,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i', $host);
    }

    /** True if the IP is publicly routable (not private, loopback, link-local, reserved or metadata). */
    public static function isPublicIp(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP)) {
            return false;
        }
        if ($ip === '169.254.169.254' || str_starts_with($ip, '169.254.')) {
            return false;
        }

        return (bool) filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    /**
     * Resolve host and require every address to be public. Returns the first safe IP, or null when unsafe.
     * Also rejects hosts such as localhost, *.local, *.internal.
     */
    public static function resolvePublicIp(string $host): ?string
    {
        $host = strtolower(trim($host, '[]'));
        if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local') || str_ends_with($host, '.internal') || str_ends_with($host, '.test')) {
            return null;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return self::isPublicIp($host) ? $host : null;
        }

        $ips = [];
        foreach (@dns_get_record($host, DNS_A) ?: [] as $r) {
            $ips[] = $r['ip'];
        }
        foreach (@dns_get_record($host, DNS_AAAA) ?: [] as $r) {
            $ips[] = $r['ipv6'];
        }
        if (! $ips && ($v4 = gethostbynamel($host))) {
            $ips = $v4;
        }
        if (! $ips) {
            return null;
        }
        foreach ($ips as $ip) {
            if (! self::isPublicIp($ip)) {
                return null;
            }
        }

        return $ips[0];
    }
}
