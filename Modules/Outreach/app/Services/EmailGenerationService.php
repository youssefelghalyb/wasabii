<?php

namespace Modules\Outreach\Services;

use Modules\Outreach\AI\Exceptions\AiPermanentException;
use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\AI\Services\PromptSanitizer;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Models\OutreachEmail;

class EmailGenerationService
{
    public const URL_TOKEN = '[PREVIEW_URL]';

    public function __construct(private AiGateway $ai, private PreviewService $previews) {}

    /** Draft from SAVED research + page. Needs a contact and a landing page; creates the preview URL. */
    public function generate(OutreachCompany $company, bool $fresh = false): OutreachEmail
    {
        $research = $company->research ?? throw new \DomainException('Research is required before generating an email.');
        $page = $company->landingPage ?? throw new \DomainException('A landing page is required before generating an email.');
        $contact = $company->primaryContact ?? throw new \DomainException('The company has no contact email.');

        $page = $this->previews->ensure($page);
        $r = $research->result;
        $brand = config('core.brand.name');

        $prompt = "Write a short, friendly, honest cold outreach email (max 140 words, plain text, no markdown) from {$brand}, a web design and software studio, "
            .'to a contact at the company below. Mention that we prepared a free website concept and that the link is at the placeholder '.self::URL_TOKEN.'. '
            ."Reference ONE or TWO real observations from the research. Do not claim to have worked with them, do not invent facts, numbers or deadlines, no pressure tactics.\n"
            .PromptSanitizer::wrap('RESEARCH', json_encode([
                'company' => PromptSanitizer::clean($company->name, 150), 'contact_name' => PromptSanitizer::clean($contact->name, 80),
                'summary' => $r['summary'] ?? null, 'services' => $r['services'] ?? [], 'opportunities' => $r['opportunities'] ?? [],
                'existing_website_weaknesses' => $r['existing_website']['weaknesses'] ?? [],
            ], JSON_UNESCAPED_UNICODE))
            ."\nReturn JSON: {\"subject\": string (max 70 chars), \"body\": string}.";

        $raw = $this->ai->generateJson(PromptSanitizer::SYSTEM_GUARD.' You write concise outreach emails.', $prompt, 'email', $fresh);
        [$subject, $body] = $this->clean($raw);

        $email = $company->email ?? new OutreachEmail(['company_id' => $company->id]);
        $email->fill([
            'contact_id' => $contact->id, 'landing_page_id' => $page->id, 'subject' => $subject,
            'body' => $this->withUrl($body, $page->previewUrl()),
            'status' => EmailStatus::Draft, 'intended_recipient' => $contact->email, 'actual_recipient' => null,
            'approved_at' => null, 'failure_message' => null,
        ])->save();

        $email->record($email->wasRecentlyCreated ? 'generated' : 'regenerated');
        $company->forceFill(['email_status' => EmailStatus::Draft, 'failure_message' => null, 'failed_stage' => null])->save();
        $company->log('email', 'Email drafted.');

        return $email;
    }

    public function update(OutreachEmail $email, string $subject, string $body): OutreachEmail
    {
        if (in_array($email->status, [EmailStatus::Sending, EmailStatus::Sent], true)) {
            throw new \DomainException('A sent email cannot be edited.');
        }
        $email->fill(['subject' => trim(strip_tags($subject)), 'body' => $this->withUrl(trim(strip_tags($body)), $email->landingPage?->previewUrl()), 'status' => EmailStatus::Draft, 'approved_at' => null])->save();
        $email->company->forceFill(['email_status' => EmailStatus::Draft])->save();
        $email->record('edited');

        return $email;
    }

    public function approve(OutreachEmail $email): void
    {
        $this->transition($email, EmailStatus::Approved, 'approved', ['approved_at' => now()]);
    }

    public function reject(OutreachEmail $email): void
    {
        $this->transition($email, EmailStatus::Rejected, 'rejected');
    }

    private function transition(OutreachEmail $email, EmailStatus $to, string $event, array $extra = []): void
    {
        if (in_array($email->status, [EmailStatus::Sending, EmailStatus::Sent], true)) {
            throw new \DomainException('This email has already been sent.');
        }
        $email->forceFill(['status' => $to] + $extra)->save();
        $email->company->forceFill(['email_status' => $to])->save();
        $email->record($event);
    }

    /** @return array{0:string,1:string} */
    private function clean(array $raw): array
    {
        $subject = trim(strip_tags((string) ($raw['subject'] ?? '')));
        $body = trim(strip_tags((string) ($raw['body'] ?? '')));
        if ($subject === '' || $body === '') {
            throw new AiPermanentException('The model returned an email without a subject or body.');
        }

        return [mb_substr($subject, 0, 120), mb_substr($body, 0, 2500)];
    }

    /** Guarantee the (server-generated) preview link is present exactly once and nothing else is trusted. */
    private function withUrl(string $body, ?string $url): string
    {
        if (! $url) {
            return $body;
        }
        $body = str_replace(self::URL_TOKEN, $url, $body);

        return str_contains($body, $url) ? $body : rtrim($body)."\n\nWebsite concept: ".$url;
    }
}
