<?php

namespace Modules\Outreach\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Modules\Outreach\Enums\StageStatus;
use Modules\Outreach\Jobs\Concerns\HandlesPipelineErrors;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\LandingPageService;

class GenerateLandingPageJob implements ShouldQueue
{
    use HandlesPipelineErrors, Queueable;

    public function __construct(public int $companyId, public bool $fresh = false) {}

    public function middleware(): array
    {
        return [(new WithoutOverlapping('outreach-company-'.$this->companyId))->releaseAfter(10)->expireAfter(300)];
    }

    public function handle(LandingPageService $pages, CampaignService $campaigns): void
    {
        $company = OutreachCompany::with(['campaign', 'research'])->find($this->companyId);
        if (! $company || ! $this->shouldRun($company)) {
            return;
        }
        // Reuse: a stored, completed page is never regenerated unless explicitly requested.
        if (! $this->fresh && $company->landing_status === StageStatus::Completed && $company->landingPage) {
            GenerateEmailJob::dispatch($company->id);

            return;
        }

        $this->guarded($company, 'landing', function () use ($company, $pages) {
            $pages->generate($company, $this->fresh);
            GenerateEmailJob::dispatch($company->id);
        });
        $company->refresh();
        if ($company->landing_status !== StageStatus::Queued) {
            $campaigns->refresh($company->campaign);
        }
    }
}
