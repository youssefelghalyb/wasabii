<?php

namespace Modules\Outreach\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Exceptions\MailSafetyException;
use Modules\Outreach\Mail\OutreachMessage;
use Modules\Outreach\Models\OutreachEmail;
use Modules\Outreach\Support\LocalMailGuard;

/**
 * Sends outreach emails to the LOCAL TEST RECIPIENT ONLY. The original contact address is stored
 * (intended_recipient) but is never used as a delivery address.
 */
class OutreachMailService
{
    public function __construct(private LocalMailGuard $guard) {}

    /**
     * @return bool true when a message was delivered to the test inbox, false when skipped (already sent / not approved).
     *
     * @throws MailSafetyException when sending is unsafe (nothing is sent; the email is marked failed so it can be retried)
     */
    public function send(OutreachEmail $email): bool
    {
        try {
            $recipient = $this->guard->assertSafe();
        } catch (MailSafetyException $e) {
            // Only an email that was actually queued for sending is marked failed (so it can be retried once fixed).
            if (in_array($email->status, [EmailStatus::Approved, EmailStatus::Failed, EmailStatus::Sending], true)) {
                $this->fail($email, $e->getMessage(), 'blocked');
            }
            throw $e;
        }

        // Atomic claim: exactly one worker can move approved/failed -> sending. Prevents duplicate sends.
        $claimed = OutreachEmail::whereKey($email->id)
            ->whereIn('status', [EmailStatus::Approved->value, EmailStatus::Failed->value])
            ->whereNotNull('approved_at')
            ->update(['status' => EmailStatus::Sending->value, 'send_key' => Str::random(40), 'attempts' => DB::raw('attempts + 1'), 'failure_message' => null]);

        if (! $claimed) {
            return false;
        }
        $email->refresh();
        $email->company->forceFill(['email_status' => EmailStatus::Sending])->save();
        $email->record('send_attempt', 'Sending to test inbox '.$recipient, ['intended' => $email->intended_recipient]);

        try {
            // The ONLY ->to() in the module. Never the contact's address.
            Mail::mailer($this->guard->mailerName())->to($recipient)->send(new OutreachMessage($email, $recipient));
        } catch (\Throwable $e) {
            $this->fail($email, 'Test inbox unavailable or send failed: '.$e->getMessage(), 'failed');

            return false;
        }

        $email->forceFill(['status' => EmailStatus::Sent, 'actual_recipient' => $recipient, 'sent_at' => now()])->save();
        $email->company->forceFill(['email_status' => EmailStatus::Sent])->save();
        $email->record('sent', 'Delivered to test inbox '.$recipient.' (intended '.$email->intended_recipient.')');

        return true;
    }

    private function fail(OutreachEmail $email, string $message, string $event): void
    {
        $email->forceFill(['status' => EmailStatus::Failed, 'failure_message' => mb_substr($message, 0, 1000)])->save();
        $email->company->forceFill(['email_status' => EmailStatus::Failed, 'failure_message' => mb_substr($message, 0, 1000), 'failed_stage' => 'email'])->save();
        $email->record($event, $message);
    }
}
