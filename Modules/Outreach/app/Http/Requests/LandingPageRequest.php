<?php

namespace Modules\Outreach\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Outreach\Services\LandingConfigValidator;

class LandingPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return [
            'brand.tagline' => ['nullable', 'string', 'max:140'],
            'brand.primary' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'brand.accent' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'brand.font' => ['required', 'in:'.implode(',', LandingConfigValidator::FONTS)],
            'brand.logo_url' => ['nullable', 'url:https', 'max:500'],
            'seo.title' => ['nullable', 'string', 'max:70'],
            'seo.description' => ['nullable', 'string', 'max:160'],
            'sections' => ['required', 'array'],
            'sections.*.enabled' => ['nullable', 'boolean'],
            'sections.*.data' => ['nullable', 'array'],
        ];
    }

    /** Merge the submitted form into the stored config (types/order stay under server control). */
    public function toConfig(array $current): array
    {
        $config = $current;
        $config['brand'] = array_merge($current['brand'], $this->input('brand', []));
        $config['seo'] = array_merge($current['seo'], $this->input('seo', []));
        $submitted = $this->input('sections', []);

        $config['sections'] = collect($current['sections'])->map(function ($section) use ($submitted) {
            $in = $submitted[$section['type']] ?? null;
            if (! $in) {
                return $section;
            }
            $data = $section['data'];
            foreach ($in['data'] ?? [] as $key => $value) {
                if ($key === 'items_text') {
                    // One item per line, "Title | description"
                    $data['items'] = collect(preg_split('/\R/', (string) $value))->filter()->map(function ($line) {
                        [$title, $desc] = array_pad(explode('|', $line, 2), 2, null);

                        return ['title' => trim($title), 'description' => $desc !== null ? trim($desc) : null];
                    })->values()->all();
                } elseif (array_key_exists($key, $data) || in_array($key, ['title', 'body', 'eyebrow', 'headline', 'subheadline', 'cta_label', 'button_label'], true)) {
                    $data[$key] = $value;
                }
            }
            $section['data'] = $data;
            $section['enabled'] = (bool) ($in['enabled'] ?? false);

            return $section;
        })->all();

        return $config;
    }
}
