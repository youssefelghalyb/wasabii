<?php

namespace Modules\Outreach\Services;

use Modules\Outreach\AI\Exceptions\AiPermanentException;

/** Validates and normalises AI research output into a fixed, safe shape. Unknown keys are dropped. */
class ResearchResultValidator
{
    /**
     * @param  array<string, mixed>  $raw
     * @param  string  $sourceText  Everything the model was shown; used to verify quotes and avoid invention.
     * @return array<string, mixed>
     */
    public function validate(array $raw, string $sourceText): array
    {
        $summary = $this->str($raw['summary'] ?? null, 600);
        if ($summary === null && empty($raw['services'])) {
            throw new AiPermanentException('Research output contained neither a summary nor services.');
        }

        $haystack = mb_strtolower($sourceText);

        // Testimonials are only kept when the quote literally occurs in the supplied material (verified).
        $testimonials = [];
        foreach ((array) ($raw['testimonials'] ?? []) as $t) {
            $quote = is_array($t) ? $this->str($t['quote'] ?? null, 300) : null;
            if ($quote && str_contains($haystack, mb_strtolower(mb_substr($quote, 0, 60)))) {
                $testimonials[] = ['quote' => $quote, 'author' => $this->str($t['author'] ?? null, 80)];
            }
        }

        return [
            'summary' => $summary,
            'industry' => $this->str($raw['industry'] ?? null, 120),
            'services' => $this->list($raw['services'] ?? [], 8, 100),
            'target_audience' => $this->str($raw['target_audience'] ?? null, 200),
            'tone' => $this->str($raw['tone'] ?? null, 80),
            'differentiators' => $this->list($raw['differentiators'] ?? [], 5, 140),
            'existing_website' => [
                'strengths' => $this->list($raw['existing_website']['strengths'] ?? [], 5, 160),
                'weaknesses' => $this->list($raw['existing_website']['weaknesses'] ?? [], 6, 160),
            ],
            'opportunities' => $this->list($raw['opportunities'] ?? [], 5, 200),
            'projects' => $this->list($raw['projects'] ?? [], 6, 140),
            'testimonials' => $testimonials,
            'brand_colors' => array_values(array_filter((array) ($raw['brand_colors'] ?? []), fn ($c) => is_string($c) && preg_match('/^#[0-9a-f]{6}$/i', $c))),
            'unknown' => $this->list($raw['unknown'] ?? [], 8, 100),
        ];
    }

    private function str(mixed $v, int $max): ?string
    {
        if (! is_scalar($v)) {
            return null;
        }
        $v = trim(strip_tags((string) $v));

        return $v === '' ? null : mb_substr($v, 0, $max);
    }

    /** @return array<int, string> */
    private function list(mixed $v, int $maxItems, int $maxLen): array
    {
        $out = [];
        foreach ((array) $v as $item) {
            if (($s = $this->str(is_array($item) ? ($item['name'] ?? $item['title'] ?? null) : $item, $maxLen)) !== null) {
                $out[] = $s;
            }
            if (count($out) >= $maxItems) {
                break;
            }
        }

        return $out;
    }
}
