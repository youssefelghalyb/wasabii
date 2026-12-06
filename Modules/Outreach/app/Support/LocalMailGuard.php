<?php

namespace Modules\Outreach\Support;

use Modules\Outreach\Exceptions\MailSafetyException;

/**
 * The single gatekeeper for outreach delivery. Sending is allowed ONLY when:
 *   1. OUTREACH_TEST_MODE is true,
 *   2. a valid OUTREACH_TEST_RECIPIENT is configured,
 *   3. the mailer is a local/testing transport (log, array, or SMTP to a local/private host).
 * There is no production sending path in this version.
 */
class LocalMailGuard
{
    public function isTestMode(): bool
    {
        return (bool) config('outreach.test_mode');
    }

    public function testRecipient(): ?string
    {
        $r = config('outreach.test_recipient');

        return is_string($r) && filter_var($r, FILTER_VALIDATE_EMAIL) ? $r : null;
    }

    public function mailerName(): string
    {
        return (string) (config('outreach.mailer') ?: config('mail.default'));
    }

    /** @throws MailSafetyException */
    public function assertSafe(): string
    {
        if (! $this->isTestMode()) {
            throw new MailSafetyException('Sending refused: OUTREACH_TEST_MODE is off. This version only sends to a local test inbox.');
        }
        if (! $recipient = $this->testRecipient()) {
            throw new MailSafetyException('Sending refused: OUTREACH_TEST_RECIPIENT is missing or invalid.');
        }
        if ($problem = $this->mailerProblem()) {
            throw new MailSafetyException('Sending refused: '.$problem);
        }

        return $recipient;
    }

    /** Returns a human-readable reason when the selected mailer is not a local transport, otherwise null. */
    public function mailerProblem(): ?string
    {
        $name = $this->mailerName();
        $mailer = config("mail.mailers.$name");
        if (! is_array($mailer)) {
            return "mailer \"$name\" is not configured.";
        }

        $transport = $mailer['transport'] ?? null;
        if (in_array($transport, ['log', 'array'], true)) {
            return null;
        }
        if ($transport === 'smtp') {
            $host = strtolower((string) ($mailer['host'] ?? ''));
            if ($this->isLocalHost($host)) {
                return null;
            }

            return "SMTP host \"$host\" is not a local test server. Point MAIL_HOST at Mailpit/MailHog/Mailtrap-local or list it in OUTREACH_ALLOWED_MAIL_HOSTS.";
        }

        // failover/roundrobin etc. could silently fall back to a real SMTP server.
        return "transport \"$transport\" is not allowed for outreach (use log, array or a local SMTP server).";
    }

    public function isLocalHost(string $host): bool
    {
        if ($host === '') {
            return false;
        }
        if (in_array($host, array_map('strtolower', config('outreach.allowed_mail_hosts', [])), true)) {
            return true;
        }
        if (in_array($host, ['localhost', '127.0.0.1', '::1', 'host.docker.internal'], true)) {
            return true;
        }
        if (str_ends_with($host, '.test') || str_ends_with($host, '.local') || str_ends_with($host, '.localhost')) {
            return true;
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return ! filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }

        // Single-label hostnames (e.g. "mailpit", "mailhog" in docker networks) cannot be public internet hosts.
        return ! str_contains($host, '.');
    }

    /** @return array<string, mixed> for the admin UI */
    public function status(): array
    {
        $problem = $this->isTestMode() ? ($this->testRecipient() ? $this->mailerProblem() : 'OUTREACH_TEST_RECIPIENT is missing or invalid.') : 'OUTREACH_TEST_MODE is off.';

        return [
            'test_mode' => $this->isTestMode(), 'recipient' => $this->testRecipient(), 'mailer' => $this->mailerName(),
            'can_send' => $problem === null, 'problem' => $problem,
        ];
    }
}
