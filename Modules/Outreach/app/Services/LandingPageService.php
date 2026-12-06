<?php

namespace Modules\Outreach\Services;

use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\AI\Services\PromptSanitizer;
use Modules\Outreach\Enums\PageStatus;
use Modules\Outreach\Enums\StageStatus;
use Modules\Outreach\Models\GeneratedLandingPage;
use Modules\Outreach\Models\OutreachCompany;

class LandingPageService
{
    public function __construct(private AiGateway $ai, private LandingConfigValidator $validator) {}

    /** Generate (or regenerate) the page from SAVED research only; never re-runs research. */
    public function generate(OutreachCompany $company, bool $fresh = false): GeneratedLandingPage
    {
        $research = $company->research;
        if (! $research) {
            throw new \DomainException('Research must be completed before generating a landing page.');
        }
        $company->forceFill(['landing_status' => StageStatus::Processing, 'failure_message' => null, 'failed_stage' => null])->save();

        $r = $research->result;
        $raw = $this->ai->generateJson(PromptSanitizer::SYSTEM_GUARD.' You write concise, honest website copy for a concept redesign.', $this->prompt($company, $r), 'landing_page', $fresh);
        $config = $this->validator->normalize($this->withBrand($raw, $company, $r), $r);

        return $this->save($company, $config);
    }

    /** Regenerate one section only, keeping the rest. */
    public function regenerateSection(GeneratedLandingPage $page, string $type): GeneratedLandingPage
    {
        $company = $page->company;
        $r = $company->research?->result ?? [];
        $prompt = "Rewrite ONLY the \"{$type}\" section of a website concept.\n".$this->context($company, $r)
            ."\nReturn JSON: {\"type\":\"{$type}\",\"data\":{...}} using the same data fields as before. Do not invent facts.";
        $raw = $this->ai->generateJson(PromptSanitizer::SYSTEM_GUARD, $prompt, 'landing_section', true);

        $config = $page->config;
        $new = $this->validator->normalize(['sections' => [['type' => $type, 'data' => $raw['data'] ?? $raw]]] + $config, $r);
        // Replace only the requested section in the existing config.
        $replacement = collect($new['sections'])->firstWhere('type', $type);
        if ($replacement) {
            $config['sections'] = collect($config['sections'])->map(fn ($s) => $s['type'] === $type ? $replacement : $s)->all();
        }

        return $this->saveConfig($page, $config);
    }

    /** Manual edit from the admin form. Goes through the same validator. */
    public function saveConfig(GeneratedLandingPage $page, array $config): GeneratedLandingPage
    {
        $normalized = $this->validator->normalize($config, $page->company->research?->result ?? []);
        $page->forceFill(['config' => $normalized, 'status' => PageStatus::Draft, 'approved_at' => null, 'version' => $page->version + 1])->save();

        return $page;
    }

    public function approve(GeneratedLandingPage $page): void
    {
        $page->forceFill(['status' => PageStatus::Approved, 'approved_at' => now()])->save();
        $page->company->log('landing', 'Landing page approved.');
    }

    private function save(OutreachCompany $company, array $config): GeneratedLandingPage
    {
        $page = $company->landingPage ?? new GeneratedLandingPage(['company_id' => $company->id]);
        $isNew = ! $page->exists;
        $page->fill([
            'config' => $config, 'status' => PageStatus::Draft, 'approved_at' => null, 'generated_at' => now(),
            'ai_model' => $this->ai->provider()->model(), 'version' => $isNew ? 1 : $page->version + 1,
        ]);
        $page->save();

        $company->forceFill(['landing_status' => StageStatus::Completed])->save();
        $company->log('landing', 'Landing page generated (v'.$page->version.').');

        return $page;
    }

    private function withBrand(array $raw, OutreachCompany $company, array $r): array
    {
        $colors = $r['brand_colors'] ?? [];
        $raw['brand'] = array_merge((array) ($raw['brand'] ?? []), [
            'name' => $company->name,
            'logo_url' => $r['logo_url'] ?? null,
            'primary' => $colors[0] ?? ($raw['brand']['primary'] ?? null),
            'accent' => $colors[1] ?? ($raw['brand']['accent'] ?? null),
        ]);

        return $raw;
    }

    private function context(OutreachCompany $company, array $r): string
    {
        return PromptSanitizer::wrap('RESEARCH', json_encode([
            'company' => PromptSanitizer::clean($company->name, 150), 'industry' => $company->industry, 'country' => $company->country,
            'summary' => $r['summary'] ?? null, 'services' => $r['services'] ?? [], 'audience' => $r['target_audience'] ?? null,
            'tone' => $r['tone'] ?? null, 'differentiators' => $r['differentiators'] ?? [], 'projects' => $r['projects'] ?? [],
            'opportunities' => $r['opportunities'] ?? [],
        ], JSON_UNESCAPED_UNICODE));
    }

    private function prompt(OutreachCompany $company, array $r): string
    {
        return "Create a website concept for this company from the research below. Only use facts present in the research.\n"
            .$this->context($company, $r)
            ."\nReturn JSON: {brand:{tagline,font:'sans|serif|display'}, seo:{title,description}, sections:[ "
            .'{type:"hero",data:{eyebrow,headline,subheadline,cta_label}}, {type:"about",data:{title,body}}, {type:"services",data:{title,items:[{title,description}]}}, '
            .'{type:"features",data:{title,items:[{title,description}]}}, {type:"projects",data:{title,items:[{title,description}]}} (only if projects exist), '
            .'{type:"cta",data:{title,body,button_label}}, {type:"contact",data:{title,body}} ] }. '
            .'Do NOT include testimonials, statistics, awards, client names or prices unless they appear in the research.';
    }
}
