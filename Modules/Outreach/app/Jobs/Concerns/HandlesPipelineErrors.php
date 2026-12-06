<?php

namespace Modules\Outreach\Jobs\Concerns;

use Modules\Outreach\AI\Exceptions\AiDisabledException;
use Modules\Outreach\AI\Exceptions\AiQuotaExhaustedException;
use Modules\Outreach\AI\Exceptions\AiRateLimitedException;
use Modules\Outreach\AI\Exceptions\AiTemporaryException;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Enums\StageStatus;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\CampaignService;

/**
 * Shared behaviour for per-company pipeline jobs: each company is processed independently, jobs
 * stop quietly when the campaign is paused/cancelled, and AI errors are classified into
 * "retry later" (rate limit / temporary), "pause the campaign" (quota / disabled) or "fail this company" (permanent).
 */
trait HandlesPipelineErrors
{
    public int $tries = 4;

    /** Exponential backoff in seconds between queue retries. */
    public function backoff(): array
    {
        return [30, 90, 240];
    }

    protected function shouldRun(OutreachCompany $company): bool
    {
        $status = $company->campaign?->status;

        return $status !== null && ! in_array($status, [CampaignStatus::Paused, CampaignStatus::Cancelled], true);
    }

    /** Run $work; classify any failure. $stage: research|landing|email. */
    protected function guarded(OutreachCompany $company, string $stage, \Closure $work): void
    {
        $column = $stage.'_status';
        try {
            $work();
        } catch (AiQuotaExhaustedException|AiDisabledException $e) {
            // Not the company's fault: leave it pending and pause the campaign with a dashboard message.
            $company->forceFill([$column => StageStatus::Pending])->save();
            $company->log($stage, 'Waiting for AI: '.$e->getMessage(), 'warning');
            app(CampaignService::class)->pauseForAi($company->campaign, $e->getMessage());
        } catch (AiRateLimitedException|AiTemporaryException $e) {
            $delay = $e instanceof AiRateLimitedException ? $e->retryAfter : 30 * (2 ** max(0, $this->attempts() - 1));
            $canRetry = $this->job && config('queue.default') !== 'sync' && $this->attempts() < $this->tries;
            if ($canRetry) {
                $company->forceFill([$column => StageStatus::Queued])->save();
                $company->log($stage, 'Temporary AI error, retrying in '.$delay.'s: '.$e->getMessage(), 'warning');
                $this->release($delay);

                return;
            }
            $company->markFailed($stage, $e->getMessage());
            app(CampaignService::class)->refresh($company->campaign);
        } catch (\Throwable $e) {
            // Permanent errors (invalid key, unusable output, validation, logic) are never retried automatically.
            $company->markFailed($stage, $e->getMessage());
            app(CampaignService::class)->refresh($company->campaign);
        }
    }
}
