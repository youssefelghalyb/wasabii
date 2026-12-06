<?php

namespace Modules\Outreach\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Modules\Outreach\Enums\StageStatus;
use Modules\Outreach\Jobs\Concerns\HandlesPipelineErrors;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\CompanyResearchService;

class ResearchCompanyJob implements ShouldQueue
{
    use HandlesPipelineErrors, Queueable;

    public function __construct(public int $companyId, public bool $fresh = false) {}

    public function middleware(): array
    {
        return [(new WithoutOverlapping('outreach-company-'.$this->companyId))->releaseAfter(10)->expireAfter(300)];
    }

    public function handle(CompanyResearchService $research, CampaignService $campaigns): void
    {
        $company = OutreachCompany::with('campaign')->find($this->companyId);
        if (! $company || ! $this->shouldRun($company)) {
            return;
        }

        $this->guarded($company, 'research', function () use ($company, $research) {
            $research->research($company, $this->fresh);
            GenerateLandingPageJob::dispatch($company->id);
        });
        $company->refresh();
        if ($company->research_status !== StageStatus::Queued) {
            $campaigns->refresh($company->campaign);
        }
    }
}
