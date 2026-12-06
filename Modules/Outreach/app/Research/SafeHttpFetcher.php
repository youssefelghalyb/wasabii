<?php

namespace Modules\Outreach\Research;

use Illuminate\Support\Facades\Http;
use Modules\Outreach\Support\UrlGuard;

/**
 * Fetches public web pages with SSRF protection: http/https only, standard ports, hostname resolved and
 * pinned to a public IP (blocks private ranges, localhost and cloud metadata), manual redirect following
 * with every hop re-validated, size and time limits, HTML only. Returns null instead of throwing.
 */
class SafeHttpFetcher
{
    public const MAX_REDIRECTS = 3;

    /** @return array{url:string, html:string}|null */
    public function fetch(string $url): ?array
    {
        for ($hop = 0; $hop <= self::MAX_REDIRECTS; $hop++) {
            $parts = parse_url($url);
            $scheme = strtolower($parts['scheme'] ?? '');
            $host = $parts['host'] ?? '';
            $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

            if (! in_array($scheme, ['http', 'https'], true) || ! in_array($port, [80, 443], true) || isset($parts['user'])) {
                return null;
            }
            $ip = UrlGuard::resolvePublicIp($host);
            if ($ip === null) {
                return null;
            }

            try {
                $response = Http::withOptions([
                    'allow_redirects' => false,
                    // Pin DNS to the validated IP so a rebinding answer cannot swap in an internal address.
                    'curl' => [CURLOPT_RESOLVE => [$host.':'.$port.':'.$ip]],
                    'stream' => true,
                ])
                    ->withHeaders(['User-Agent' => 'WassabiiResearchBot/1.0', 'Accept' => 'text/html,application/xhtml+xml'])
                    ->timeout((int) config('outreach.research.timeout'))
                    ->get($url);
            } catch (\Throwable) {
                return null;
            }

            if ($response->redirect()) {
                $next = $response->header('Location');
                if (! $next) {
                    return null;
                }
                $url = $this->absolute($url, $next);

                continue;
            }
            if (! $response->successful()) {
                return null;
            }
            $type = strtolower($response->header('Content-Type'));
            if ($type !== '' && ! str_contains($type, 'html') && ! str_contains($type, 'text/plain')) {
                return null;
            }

            $max = (int) config('outreach.research.max_bytes');
            $stream = $response->toPsrResponse()->getBody();
            $html = '';
            while (! $stream->eof() && strlen($html) < $max) {
                $html .= $stream->read(8192);
            }

            return ['url' => $url, 'html' => substr($html, 0, $max)];
        }

        return null;
    }

    private function absolute(string $base, string $location): string
    {
        if (preg_match('#^https?://#i', $location)) {
            return $location;
        }
        $p = parse_url($base);
        $origin = $p['scheme'].'://'.$p['host'].(isset($p['port']) ? ':'.$p['port'] : '');
        if (str_starts_with($location, '//')) {
            return $p['scheme'].':'.$location;
        }
        if (str_starts_with($location, '/')) {
            return $origin.$location;
        }

        return $origin.rtrim(dirname($p['path'] ?? '/'), '/').'/'.$location;
    }
}
