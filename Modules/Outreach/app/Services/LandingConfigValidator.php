<?php

namespace Modules\Outreach\Services;

/**
 * The only way a landing page config enters the database. AI output (or a manual edit) is reduced to a
 * whitelist of section types and plain-text fields. No HTML, PHP, Blade or JS from the model is ever kept.
 */
class LandingConfigValidator
{
    public const SECTIONS = ['hero', 'about', 'services', 'features', 'projects', 'testimonials', 'cta', 'contact'];

    public const FONTS = ['sans', 'serif', 'display'];

    /** @param array<string, mixed> $raw @param array<string, mixed> $research normalised research result (used to enforce "verified only") */
    public function normalize(array $raw, array $research = []): array
    {
        $brand = (array) ($raw['brand'] ?? []);
        $name = $this->t($brand['name'] ?? null, 80) ?? 'Your company';

        $config = [
            'version' => 1,
            'brand' => [
                'name' => $name,
                'tagline' => $this->t($brand['tagline'] ?? null, 140),
                'logo_url' => $this->url($brand['logo_url'] ?? null),
                'primary' => $this->color($brand['primary'] ?? null, '#1f3a2e'),
                'accent' => $this->color($brand['accent'] ?? null, '#a6ff5e'),
                'font' => in_array($brand['font'] ?? null, self::FONTS, true) ? $brand['font'] : 'sans',
            ],
            'seo' => [
                'title' => $this->t($raw['seo']['title'] ?? null, 70) ?? $name,
                'description' => $this->t($raw['seo']['description'] ?? null, 160),
            ],
            'sections' => [],
        ];

        $seen = [];
        foreach ((array) ($raw['sections'] ?? []) as $section) {
            $type = is_array($section) ? ($section['type'] ?? null) : null;
            if (! in_array($type, self::SECTIONS, true) || isset($seen[$type])) {
                continue;
            }
            $data = $this->section($type, (array) ($section['data'] ?? []), $research);
            if ($data === null) {
                continue;
            }
            $seen[$type] = true;
            $config['sections'][] = ['type' => $type, 'enabled' => (bool) ($section['enabled'] ?? true), 'data' => $data];
        }

        // Hero and contact are always present so a page can never render without a call to action.
        if (! isset($seen['hero'])) {
            array_unshift($config['sections'], ['type' => 'hero', 'enabled' => true, 'data' => $this->section('hero', [], $research)]);
        }
        if (! isset($seen['contact'])) {
            $config['sections'][] = ['type' => 'contact', 'enabled' => true, 'data' => $this->section('contact', [], $research)];
        }

        return $config;
    }

    private function section(string $type, array $d, array $research): ?array
    {
        return match ($type) {
            'hero' => [
                'eyebrow' => $this->t($d['eyebrow'] ?? null, 60),
                'headline' => $this->t($d['headline'] ?? null, 120) ?? 'A modern website for your business',
                'subheadline' => $this->t($d['subheadline'] ?? null, 260),
                'cta_label' => $this->t($d['cta_label'] ?? null, 30) ?? 'Get in touch',
            ],
            'about' => ['title' => $this->t($d['title'] ?? null, 80) ?? 'About us', 'body' => $this->t($d['body'] ?? null, 900)],
            'services' => $this->items($d, 'Our services', 8),
            'features' => $this->items($d, 'Why choose us', 6),
            // Projects are only allowed when real projects were found during research.
            'projects' => empty($research['projects']) ? null : $this->items($d, 'Selected work', 6),
            // Testimonials only if verified (quote literally present in research material).
            'testimonials' => $this->testimonials($d, $research),
            'cta' => [
                'title' => $this->t($d['title'] ?? null, 90) ?? 'Ready to talk?',
                'body' => $this->t($d['body'] ?? null, 240),
                'button_label' => $this->t($d['button_label'] ?? null, 30) ?? 'Contact us',
            ],
            'contact' => [
                'title' => $this->t($d['title'] ?? null, 80) ?? 'Contact',
                'body' => $this->t($d['body'] ?? null, 300) ?? 'Tell us about your project and we will get back to you.',
            ],
        };
    }

    private function items(array $d, string $defaultTitle, int $max): ?array
    {
        $items = [];
        foreach ((array) ($d['items'] ?? []) as $i) {
            $i = is_string($i) ? ['title' => $i] : (array) $i;
            if ($title = $this->t($i['title'] ?? null, 70)) {
                $items[] = ['title' => $title, 'description' => $this->t($i['description'] ?? null, 220)];
            }
            if (count($items) >= $max) {
                break;
            }
        }

        return $items ? ['title' => $this->t($d['title'] ?? null, 80) ?? $defaultTitle, 'items' => $items] : null;
    }

    private function testimonials(array $d, array $research): ?array
    {
        $verified = collect($research['testimonials'] ?? [])->pluck('quote')->map(fn ($q) => mb_strtolower((string) $q))->all();
        $items = [];
        foreach ((array) ($d['items'] ?? []) as $i) {
            $quote = $this->t($i['quote'] ?? null, 300);
            if ($quote && in_array(mb_strtolower($quote), $verified, true)) {
                $items[] = ['quote' => $quote, 'author' => $this->t($i['author'] ?? null, 80)];
            }
        }

        return $items ? ['title' => $this->t($d['title'] ?? null, 80) ?? 'What clients say', 'items' => $items] : null;
    }

    private function t(mixed $v, int $max): ?string
    {
        if (! is_scalar($v)) {
            return null;
        }
        $v = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $v)));

        return $v === '' ? null : mb_substr($v, 0, $max);
    }

    private function color(mixed $v, string $default): string
    {
        return is_string($v) && preg_match('/^#[0-9a-f]{6}$/i', $v) ? strtolower($v) : $default;
    }

    private function url(mixed $v): ?string
    {
        if (! is_string($v) || ! preg_match('#^https://[^\s"\'<>]+$#i', $v) || strlen($v) > 500) {
            return null;
        }

        return $v;
    }
}
