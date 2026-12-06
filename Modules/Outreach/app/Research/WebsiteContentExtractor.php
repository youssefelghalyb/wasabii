<?php

namespace Modules\Outreach\Research;

use Modules\Outreach\AI\Services\PromptSanitizer;

/** Turns raw HTML into small, plain-text facts. Scripts, styles and markup never reach the AI prompt. */
class WebsiteContentExtractor
{
    /** @return array{title:?string, description:?string, headings:array, text:string, colors:array, logo:?string, links:array, emails:array} */
    public function extract(string $html, string $baseUrl): array
    {
        $dom = new \DOMDocument;
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?>'.$html, LIBXML_NOWARNING | LIBXML_NOERROR | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        $xp = new \DOMXPath($dom);

        $meta = fn (string $q) => $xp->query($q)->item(0)?->getAttribute('content') ?: null;
        $title = $xp->query('//title')->item(0)?->textContent;

        $headings = [];
        foreach ($xp->query('//h1|//h2|//h3') as $h) {
            $t = PromptSanitizer::clean($h->textContent, 120);
            if ($t !== '' && count($headings) < 20) {
                $headings[] = $t;
            }
        }

        foreach ($xp->query('//script|//style|//noscript|//svg|//iframe|//template') as $n) {
            $n->parentNode?->removeChild($n);
        }
        $text = PromptSanitizer::clean($xp->query('//body')->item(0)?->textContent ?? '', (int) config('outreach.research.max_text_chars'));

        $colors = [];
        if ($c = $meta('//meta[@name="theme-color"]')) {
            $colors[] = $c;
        }
        if (preg_match_all('/#(?:[0-9a-f]{6})\b/i', $html, $m)) {
            foreach (array_count_values(array_map('strtolower', $m[0])) as $hex => $n) {
                if (! in_array($hex, ['#ffffff', '#000000', '#333333', '#eeeeee', '#f5f5f5', '#cccccc', '#999999', '#666666'], true)) {
                    $colors[$hex] = $n;
                }
            }
        }
        $themeColor = array_filter($colors, 'is_string');
        $freq = array_filter($colors, 'is_int');
        arsort($freq);
        $palette = array_values(array_unique(array_filter([...array_values($themeColor), ...array_slice(array_keys($freq), 0, 3)], fn ($c) => preg_match('/^#[0-9a-f]{6}$/i', $c))));

        $logo = null;
        foreach (['//meta[@property="og:image"]/@content', '//link[contains(@rel,"icon")]/@href'] as $q) {
            if (($v = $xp->query($q)->item(0)?->nodeValue) && ($abs = $this->absolute($baseUrl, $v))) {
                $logo = $abs;
                break;
            }
        }

        $links = [];
        foreach ($xp->query('//a[@href]') as $a) {
            $href = $this->absolute($baseUrl, $a->getAttribute('href'));
            $label = strtolower($a->textContent.' '.$a->getAttribute('href'));
            if ($href && $this->sameHost($baseUrl, $href) && preg_match('/about|service|solution|work|portfolio|product|what-we|company/', $label)) {
                $links[$href] = true;
            }
        }

        preg_match_all('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text, $em);

        return [
            'title' => $title ? PromptSanitizer::clean($title, 160) : null,
            'description' => ($d = $meta('//meta[@name="description"]')) ? PromptSanitizer::clean($d, 300) : null,
            'headings' => $headings, 'text' => $text, 'colors' => $palette, 'logo' => $logo,
            'links' => array_slice(array_keys($links), 0, 6), 'emails' => array_values(array_unique($em[0] ?? [])),
        ];
    }

    private function absolute(string $base, string $href): ?string
    {
        $href = trim($href);
        if ($href === '' || preg_match('#^(javascript|mailto|tel|data):#i', $href)) {
            return null;
        }
        if (preg_match('#^https?://#i', $href)) {
            return $href;
        }
        $p = parse_url($base);
        $origin = $p['scheme'].'://'.$p['host'];
        if (str_starts_with($href, '//')) {
            return $p['scheme'].':'.$href;
        }
        if (str_starts_with($href, '/')) {
            return $origin.$href;
        }
        if (str_starts_with($href, '#')) {
            return null;
        }

        return $origin.'/'.ltrim($href, './');
    }

    private function sameHost(string $a, string $b): bool
    {
        return preg_replace('/^www\./', '', (string) parse_url($a, PHP_URL_HOST)) === preg_replace('/^www\./', '', (string) parse_url($b, PHP_URL_HOST));
    }
}
