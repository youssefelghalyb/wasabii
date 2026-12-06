<?php

namespace Modules\Outreach\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Jobs\Concerns\HandlesPipelineErrors;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\EmailGenerationService;

class GenerateEmailJob implements ShouldQueue
{
    use HandlesPipelineErrors, Queueable;

    public function __construct(public int $companyId, public bool $fresh = false) {}

    public function middleware(): array
    {
        return [(new WithoutOverlapping('outreach-company-'.$this->companyId))->releaseAfter(10)->expireAfter(300)];
    }

    public function handle(EmailGenerationService $emails, CampaignService $campaigns): void
    {
        $company = OutreachCompany::with(['campaign', 'research', 'landingPage', 'email'])->find($this->companyId);
        if (! $company || ! $this->shouldRun($company)) {
            return;
        }
        if (! $this->fresh && $company->email && $company->email_status !== EmailStatus::None && $company->email_status !== EmailStatus::Failed) {
            return; // already drafted: reuse
        }

        $this->guarded($company, 'email', function () use ($company, $emails) {
            $email = $emails->generate($company, $this->fresh);
            // Auto-send only when the campaign explicitly opted in; the email is still routed to the test inbox only.
            if ($company->campaign->auto_send) {
                $emails->approve($email);
                SendTestEmailJob::dispatch($email->id);
            }
        });
        $campaigns->refresh($company->campaign);
    }
}
