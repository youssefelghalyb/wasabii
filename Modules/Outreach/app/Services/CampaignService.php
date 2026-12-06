<?php

namespace Modules\Outreach\Services;

use Illuminate\Support\Facades\DB;
use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Enums\StageStatus;
use Modules\Outreach\Jobs\GenerateEmailJob;
use Modules\Outreach\Jobs\GenerateLandingPageJob;
use Modules\Outreach\Jobs\ImportCompaniesJob;
use Modules\Outreach\Jobs\ResearchCompanyJob;
use Modules\Outreach\Jobs\SendTestEmailJob;
use Modules\Outreach\Models\OutreachCampaign;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Models\OutreachEmail;
use Modules\Outreach\Models\OutreachImport;
use Modules\Outreach\Models\OutreachLog;
use Modules\Outreach\Support\UrlGuard;

class CampaignService
{
    public function __construct(private AiGateway $ai) {}

    public function create(array $data, ?int $userId): OutreachCampaign
    {
        return OutreachCampaign::create([
            'user_id' => $userId, 'name' => $data['name'], 'description' => $data['description'] ?? null,
            'auto_send' => (bool) ($data['auto_send'] ?? false), 'preview_days' => (int) ($data['preview_days'] ?? config('outreach.preview.default_days')),
            'status' => CampaignStatus::Draft,
        ]);
    }

    /** Persist the admin's row selection, attach the import to a campaign and queue the import job. */
    public function confirmImport(OutreachImport $import, OutreachCampaign $campaign, array $selectedRowIds): void
    {
        DB::transaction(function () use ($import, $campaign, $selectedRowIds) {
            // Invalid rows can never be selected; duplicates only if the admin explicitly ticked them.
            $import->rows()->update(['selected' => false]);
            $import->rows()->whereIn('id', $selectedRowIds)->where('is_valid', true)->update(['selected' => true]);
            $import->update(['campaign_id' => $campaign->id, 'status' => 'confirmed']);
            $this->transition($campaign, CampaignStatus::Importing, 'Importing companies…');
        });

        ImportCompaniesJob::dispatch($import->id);
    }

    /** Called by the import job. Creates companies + contacts for the selected valid rows. */
    public function createCompanies(OutreachImport $import): int
    {
        $campaign = $import->campaign()->firstOrFail();
        $count = 0;

        foreach ($import->rows()->where('selected', true)->where('is_valid', true)->cursor() as $row) {
            $d = $row->data;
            DB::transaction(function () use ($campaign, $d) {
                $site = UrlGuard::normalizeWebsite($d['website'] ?? null);
                $company = OutreachCompany::create([
                    'campaign_id' => $campaign->id, 'name' => $d['company_name'], 'website' => $site,
                    'domain' => UrlGuard::domain($site), 'industry' => $d['industry'] ?? null,
                    'country' => $d['country'] ?? null, 'notes' => $d['notes'] ?? null,
                    'import_status' => StageStatus::Completed, 'research_status' => StageStatus::Pending, 'landing_status' => StageStatus::Pending, 'email_status' => EmailStatus::None,
                ]);
                $company->contacts()->create(['name' => $d['contact_name'] ?? null, 'email' => mb_strtolower($d['email']), 'is_primary' => true]);
            });
            $count++;
        }
        $campaign->logs()->create(['stage' => 'import', 'message' => "Imported $count companies from {$import->original_filename}.", 'level' => 'info']);

        return $count;
    }

    /** Move a campaign into Processing and queue research for every company that still needs work. */
    public function start(OutreachCampaign $campaign): void
    {
        $this->transition($campaign, CampaignStatus::Processing, null);
        $this->dispatchPending($campaign);
        $this->refresh($campaign);
    }

    public function pause(OutreachCampaign $campaign, ?string $message = null): void
    {
        $campaign->update(['previous_status' => $campaign->status->value]);
        $this->transition($campaign, CampaignStatus::Paused, $message ?? 'Paused by an administrator.');
    }

    public function resume(OutreachCampaign $campaign): void
    {
        $this->transition($campaign, CampaignStatus::Processing, null);
        $this->dispatchPending($campaign);
        $this->refresh($campaign);
    }

    public function cancel(OutreachCampaign $campaign): void
    {
        $this->transition($campaign, CampaignStatus::Cancelled, 'Cancelled.');
    }

    /** Re-queue only the failed stages (never repeats completed work). */
    public function retryFailed(OutreachCampaign $campaign): int
    {
        $n = 0;
        foreach ($campaign->companies()->where(fn ($q) => $q->where('research_status', 'failed')->orWhere('landing_status', 'failed')->orWhere('email_status', 'failed'))->get() as $company) {
            $n += $this->retryCompany($company) ? 1 : 0;
        }
        if ($n && in_array($campaign->status, [CampaignStatus::Failed, CampaignStatus::ReadyForReview, CampaignStatus::Completed], true)) {
            $this->transition($campaign, CampaignStatus::Processing, null);
        }

        return $n;
    }

    public function retryCompany(OutreachCompany $company): bool
    {
        $stage = $company->failed_stage;
        if ($stage === 'email') {
            $email = $company->email;
            if ($email && $email->approved_at) {
                SendTestEmailJob::dispatch($email->id);
            } elseif ($company->research_status === StageStatus::Completed && $company->landing_status === StageStatus::Completed) {
                GenerateEmailJob::dispatch($company->id);
            }
        } elseif ($stage === 'landing') {
            $company->forceFill(['landing_status' => StageStatus::Queued, 'failure_message' => null, 'failed_stage' => null])->save();
            GenerateLandingPageJob::dispatch($company->id);
        } else {
            $company->forceFill(['research_status' => StageStatus::Queued, 'failure_message' => null, 'failed_stage' => null])->save();
            ResearchCompanyJob::dispatch($company->id);
        }

        return true;
    }

    /** Queue everything not yet done. Completed stages are skipped, so no AI call is repeated. */
    public function dispatchPending(OutreachCampaign $campaign): void
    {
        foreach ($campaign->companies()->get() as $company) {
            if ($company->research_status === StageStatus::Completed) {
                if ($company->landing_status !== StageStatus::Completed && $company->landing_status !== StageStatus::Failed) {
                    GenerateLandingPageJob::dispatch($company->id);
                } elseif ($company->landing_status === StageStatus::Completed && $company->email_status === EmailStatus::None) {
                    GenerateEmailJob::dispatch($company->id);
                }
            } elseif ($company->research_status !== StageStatus::Failed) {
                $company->forceFill(['research_status' => StageStatus::Queued])->save();
                ResearchCompanyJob::dispatch($company->id);
            }
        }
    }

    /** Send every approved email in a campaign (explicit admin action). */
    public function sendApproved(OutreachCampaign $campaign): int
    {
        $ids = OutreachEmail::whereIn('company_id', $campaign->companies()->select('id'))
            ->where('status', EmailStatus::Approved->value)->pluck('id');
        foreach ($ids as $id) {
            SendTestEmailJob::dispatch($id);
        }
        if ($ids->isNotEmpty()) {
            $this->transition($campaign, CampaignStatus::Sending, null);
        }

        return $ids->count();
    }

    /** Recompute the campaign status from its companies. Safe to call from any job. */
    public function refresh(OutreachCampaign $campaign): void
    {
        $campaign->refresh();
        if (! $campaign->status->isActive() && $campaign->status !== CampaignStatus::ReadyForReview) {
            return;
        }
        $c = $campaign->companies();
        $total = (clone $c)->count();
        if ($total === 0) {
            return;
        }
        $inFlight = (clone $c)->where(function ($q) {
            $q->whereIn('research_status', ['pending', 'queued', 'processing'])
                ->orWhereIn('landing_status', ['queued', 'processing'])
                ->orWhere(fn ($w) => $w->where('research_status', 'completed')->whereIn('landing_status', ['pending']))
                ->orWhere(fn ($w) => $w->where('landing_status', 'completed')->where('email_status', 'none'))
                ->orWhere('email_status', 'sending');
        })->count();

        if ($inFlight > 0) {
            return;
        }
        $sent = (clone $c)->where('email_status', 'sent')->count();
        $failed = (clone $c)->where(fn ($q) => $q->where('research_status', 'failed')->orWhere('landing_status', 'failed')->orWhere('email_status', 'failed'))->count();
        $awaiting = (clone $c)->whereIn('email_status', ['draft', 'approved'])->count();

        if ($awaiting > 0) {
            $this->transition($campaign, CampaignStatus::ReadyForReview, null);
        } elseif ($sent === 0 && $failed === $total) {
            $this->transition($campaign, CampaignStatus::Failed, 'Every company failed. Check the errors and retry.');
        } else {
            $this->transition($campaign, CampaignStatus::Completed, null);
        }
    }

    /** Pause (not fail) because the AI quota is exhausted / AI disabled. Companies stay pending. */
    public function pauseForAi(OutreachCampaign $campaign, string $reason): void
    {
        $campaign->refresh();
        if ($campaign->status->isActive()) {
            $campaign->update(['previous_status' => $campaign->status->value]);
            $this->transition($campaign, CampaignStatus::Paused, 'AI paused: '.$reason);
        }
    }

    public function transition(OutreachCampaign $campaign, CampaignStatus $to, ?string $message): void
    {
        $campaign->refresh();
        if ($campaign->status === $to) {
            if ($message !== null) {
                $campaign->update(['status_message' => $message]);
            }

            return;
        }
        if (! $campaign->status->canTransitionTo($to)) {
            throw new \DomainException("Cannot move a {$campaign->status->label()} campaign to {$to->label()}.");
        }
        $campaign->update(['status' => $to, 'status_message' => $message]);
        OutreachLog::create(['campaign_id' => $campaign->id, 'stage' => 'campaign', 'level' => 'info', 'message' => 'Campaign '.strtolower($to->label()).($message ? ': '.$message : '.')]);
    }
}
