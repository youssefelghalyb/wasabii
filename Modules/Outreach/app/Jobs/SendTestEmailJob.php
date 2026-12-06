<?php

namespace Modules\Outreach\Jobs;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Exceptions\MailSafetyException;
use Modules\Outreach\Models\OutreachEmail;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\OutreachMailService;

/** Delivers one approved email to the LOCAL TEST INBOX only. Unique per email: no duplicate sends. */
class SendTestEmailJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public int $uniqueFor = 120;

    public function __construct(public int $emailId) {}

    public function uniqueId(): string
    {
        return (string) $this->emailId;
    }

    public function handle(OutreachMailService $mail, CampaignService $campaigns): void
    {
        $email = OutreachEmail::with('company.campaign')->find($this->emailId);
        if (! $email) {
            return;
        }
        $campaign = $email->company->campaign;
        if (in_array($campaign->status, [CampaignStatus::Paused, CampaignStatus::Cancelled], true)) {
            return;
        }

        try {
            $mail->send($email);
        } catch (MailSafetyException) {
            // Already recorded as a failed, retryable email by the mail service.
        }
        $campaigns->refresh($campaign);
    }
}
