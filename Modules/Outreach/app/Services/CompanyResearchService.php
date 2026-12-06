<?php

namespace Modules\Outreach\Services;

use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\AI\Services\PromptSanitizer;
use Modules\Outreach\Enums\StageStatus;
use Modules\Outreach\Models\CompanyResearch;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Research\Contracts\SearchProviderInterface;
use Modules\Outreach\Research\SafeHttpFetcher;
use Modules\Outreach\Research\WebsiteContentExtractor;
use Modules\Outreach\Support\UrlGuard;

class CompanyResearchService
{
    public function __construct(
        private AiGateway $ai,
        private SafeHttpFetcher $fetcher,
        private WebsiteContentExtractor $extractor,
        private SearchProviderInterface $search,
        private ResearchResultValidator $validator,
    ) {}

    /**
     * Research once and store. Existing research is reused (no AI call) unless $fresh is true.
     */
    public function research(OutreachCompany $company, bool $fresh = false): CompanyResearch
    {
        if (! $fresh && $company->research) {
            $company->forceFill(['research_status' => StageStatus::Completed])->save();

            return $company->research;
        }

        $company->forceFill(['research_status' => StageStatus::Processing, 'failure_message' => null, 'failed_stage' => null])->save();

        $sources = ['spreadsheet'];
        $sourceText = '';
        $colors = [];
        $logo = null;
        $reasons = [];

        $block = [
            'company_name' => PromptSanitizer::clean($company->name, 150),
            'website' => $company->website,
            'industry' => PromptSanitizer::clean($company->industry, 100),
            'country' => PromptSanitizer::clean($company->country, 80),
            'notes' => PromptSanitizer::clean($company->notes, 600),
        ];
        $sourceText .= json_encode($block);

        if ($company->website && config('outreach.ai.web_research')) {
            [$pages, $colors, $logo] = $this->crawl($company->website);
            if ($pages) {
                foreach ($pages as $p) {
                    $sources[] = $p['url'];
                    $sourceText .= "\n".$p['summary'];
                }
            } else {
                $reasons[] = 'The website could not be fetched (unreachable, blocked, or not a public page).';
            }
            foreach ($this->search->search($company->name.' '.($company->country ?? '')) as $hit) {
                $sources[] = $hit['url'];
                $sourceText .= "\n".PromptSanitizer::clean($hit['title'].' '.$hit['snippet'], 400);
            }
        } elseif (! $company->website) {
            $reasons[] = 'No website was supplied; research relies on spreadsheet data only.';
        }

        $prompt = "Research this company for a cold-outreach website concept. Use ONLY the material below.\n\n"
            .PromptSanitizer::wrap('COMPANY_MATERIAL', $sourceText)
            ."\n\nReturn JSON with keys: summary (string), industry, services (string[]), target_audience, tone, differentiators (string[]), "
            .'existing_website {strengths: string[], weaknesses: string[]}, opportunities (string[]; ways a better website would help), projects (string[]), '
            .'testimonials [{quote, author}] (ONLY quotes copied verbatim from the material), brand_colors (hex[]), unknown (string[]; things you could not determine).';

        $raw = $this->ai->generateJson(PromptSanitizer::SYSTEM_GUARD.' You are a careful business analyst.', $prompt, 'research');
        $result = $this->validator->validate($raw, $sourceText);

        // Colours come from the real website, not the model.
        if ($colors) {
            $result['brand_colors'] = $colors;
        }
        $result['logo_url'] = $logo;

        $hasSite = count($sources) > 1;
        $completeness = match (true) {
            $hasSite && ! empty($result['services']) && $result['summary'] => 'complete',
            $hasSite || ! empty($result['services']) => 'partial',
            default => 'minimal',
        };
        if ($completeness !== 'complete' && ! $reasons) {
            $reasons[] = 'Limited source material was available.';
        }

        $research = CompanyResearch::updateOrCreate(['company_id' => $company->id], [
            'result' => $result, 'completeness' => $completeness, 'sources' => array_values(array_unique($sources)),
            'incomplete_reason' => $reasons ? implode(' ', $reasons) : null,
            'ai_provider' => $this->ai->provider()->name(), 'ai_model' => $this->ai->provider()->model(),
        ]);

        $company->forceFill(['research_status' => StageStatus::Completed])->save();
        $company->log('research', 'Research completed ('.$completeness.').');

        return $research;
    }

    /** @return array{0: array<int, array{url:string, summary:string}>, 1: array<int,string>, 2: ?string} */
    private function crawl(string $website): array
    {
        $pages = [];
        $colors = [];
        $logo = null;
        $home = $this->fetcher->fetch($website);
        if (! $home) {
            return [[], [], null];
        }
        $data = $this->extractor->extract($home['html'], $home['url']);
        $pages[] = ['url' => $home['url'], 'summary' => $this->summarise($home['url'], $data)];
        $colors = $data['colors'];
        $logo = $data['logo'];

        foreach (array_slice($data['links'], 0, max(0, (int) config('outreach.research.max_pages') - 1)) as $link) {
            if (($page = $this->fetcher->fetch($link)) && ($d = $this->extractor->extract($page['html'], $page['url']))) {
                $pages[] = ['url' => $page['url'], 'summary' => $this->summarise($page['url'], $d)];
            }
        }

        return [$pages, $colors, $logo];
    }

    private function summarise(string $url, array $d): string
    {
        return 'PAGE '.$url."\nTitle: ".$d['title']."\nDescription: ".$d['description']."\nHeadings: ".implode(' | ', $d['headings'])."\nText: ".$d['text'];
    }

    public static function domainOf(?string $site): ?string
    {
        return UrlGuard::domain($site);
    }
}
