<?php

namespace Modules\Outreach\Tests\Feature;

use App\Models\User;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Mail;
use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Exceptions\MailSafetyException;
use Modules\Outreach\Jobs\SendTestEmailJob;
use Modules\Outreach\Mail\OutreachMessage;
use Modules\Outreach\Models\AiRequest;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\CompanyResearchService;
use Modules\Outreach\Services\EmailGenerationService;
use Modules\Outreach\Services\LandingPageService;
use Modules\Outreach\Services\OutreachMailService;
use Modules\Outreach\Services\PreviewService;
use Modules\Outreach\Support\LocalMailGuard;

class PreviewEmailAdminTest extends OutreachTestCase
{
    /** Company with research, landing page and a drafted email. */
    private function ready(): OutreachCompany
    {
        $company = $this->company();
        app(CompanyResearchService::class)->research($company);
        app(LandingPageService::class)->generate($company->fresh());
        app(EmailGenerationService::class)->generate($company->fresh());

        return $company->fresh(['email', 'landingPage']);
    }

    private function approved(): OutreachCompany
    {
        $company = $this->ready();
        app(EmailGenerationService::class)->approve($company->email);

        return $company->fresh(['email', 'landingPage']);
    }

    // ---- previews ----------------------------------------------------------------------------------------------

    public function test_preview_is_public_noindex_labelled_and_leaks_nothing_internal(): void
    {
        $company = $this->ready();
        $url = $company->landingPage->previewUrl();

        $response = $this->get($url)->assertOk();
        $response->assertSee('Website concept');
        $response->assertSee('Fast, friendly plumbing');
        $response->assertSee('mailto:', false);
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
        $response->assertDontSee('INTERNAL: do not leak');
        $response->assertDontSee('jane@acme-plumbing.example');
        $response->assertDontSee('Not mobile friendly'); // research findings stay internal
        $this->assertGreaterThanOrEqual(48, strlen($company->landingPage->preview_token));
        $this->assertGuest();
    }

    public function test_preview_counts_views(): void
    {
        $page = $this->ready()->landingPage;
        $this->get($page->previewUrl());
        $this->get($page->previewUrl());

        $page->refresh();
        $this->assertSame(2, $page->preview_views);
        $this->assertNotNull($page->first_viewed_at);
    }

    public function test_unknown_expired_and_revoked_links_are_unavailable(): void
    {
        $page = $this->ready()->landingPage;
        $previews = app(PreviewService::class);

        $this->get(route('outreach.preview', str_repeat('a', 48)))->assertNotFound();
        $this->get('/preview/short')->assertNotFound();

        $page->update(['preview_expires_at' => now()->subMinute()]);
        $this->get($page->previewUrl())->assertNotFound();

        $previews->extend($page->fresh(), 5);
        $this->get($page->fresh()->previewUrl())->assertOk();

        $previews->revoke($page->fresh());
        $this->get($page->fresh()->previewUrl())->assertNotFound();
    }

    public function test_regenerating_the_link_invalidates_the_old_one(): void
    {
        $page = $this->ready()->landingPage;
        $old = $page->previewUrl();

        $new = app(PreviewService::class)->issue($page->fresh())->previewUrl();

        $this->assertNotSame($old, $new);
        $this->get($old)->assertNotFound();
        $this->get($new)->assertOk();
    }

    public function test_preview_is_rate_limited(): void
    {
        config(['outreach.preview.rate_limit_per_minute' => 3]);
        for ($i = 0; $i < 3; $i++) {
            $this->get('/preview/'.str_repeat('b', 48))->assertNotFound();
        }
        $this->get('/preview/'.str_repeat('b', 48))->assertStatus(429);
    }

    // ---- email generation ------------------------------------------------------------------------------------

    public function test_email_is_drafted_with_preview_url_and_both_recipients_tracked(): void
    {
        $company = $this->ready();
        $email = $company->email;

        $this->assertSame(EmailStatus::Draft, $email->status);
        $this->assertStringContainsString($company->landingPage->previewUrl(), $email->body);
        $this->assertStringNotContainsString('[PREVIEW_URL]', $email->body);
        $this->assertSame('jane@acme-plumbing.example', $email->intended_recipient);
        $this->assertNull($email->actual_recipient);
    }

    public function test_email_can_be_edited_approved_and_rejected_but_not_sent_until_approved(): void
    {
        Mail::fake();
        $company = $this->ready();
        $svc = app(EmailGenerationService::class);

        $svc->update($company->email, 'New subject', 'New body');
        $this->assertSame('New subject', $company->email->fresh()->subject);
        $this->assertStringContainsString($company->landingPage->previewUrl(), $company->email->fresh()->body);

        $this->assertFalse(app(OutreachMailService::class)->send($company->email->fresh()));
        Mail::assertNothingSent();

        $svc->reject($company->email->fresh());
        $this->assertSame(EmailStatus::Rejected, $company->email->fresh()->status);
        $svc->approve($company->email->fresh());
        $this->assertSame(EmailStatus::Approved, $company->email->fresh()->status);
    }

    // ---- local-only delivery (CRITICAL) ------------------------------------------------------------------------

    public function test_email_goes_only_to_the_test_recipient_never_the_original_contact(): void
    {
        Mail::fake();
        $company = $this->approved();

        $this->assertTrue(app(OutreachMailService::class)->send($company->email));

        Mail::assertSent(OutreachMessage::class, 1);
        Mail::assertSent(OutreachMessage::class, function (OutreachMessage $m) {
            return $m->hasTo('inbox@local.test')
                && ! $m->hasTo('jane@acme-plumbing.example')
                && count($m->to) === 1 && empty($m->cc) && empty($m->bcc)
                && str_contains($m->envelope()->subject, '[TEST → jane@acme-plumbing.example]');
        });
        $email = $company->email->fresh();
        $this->assertSame(EmailStatus::Sent, $email->status);
        $this->assertSame('inbox@local.test', $email->actual_recipient);
        $this->assertSame('jane@acme-plumbing.example', $email->intended_recipient);
    }

    public function test_rendered_message_shows_test_banner_with_intended_and_actual_recipient(): void
    {
        $company = $this->approved();
        $html = (new OutreachMessage($company->email, 'inbox@local.test'))->render();

        $this->assertStringContainsString('TEST MODE', $html);
        $this->assertStringContainsString('jane@acme-plumbing.example', $html);
        $this->assertStringContainsString('inbox@local.test', $html);
    }

    public function test_sending_is_refused_when_test_mode_is_off(): void
    {
        Mail::fake();
        config(['outreach.test_mode' => false]);
        $company = $this->approved();

        try {
            app(OutreachMailService::class)->send($company->email);
            $this->fail('expected MailSafetyException');
        } catch (MailSafetyException $e) {
            $this->assertStringContainsString('TEST_MODE', $e->getMessage());
        }

        Mail::assertNothingSent();
        Mail::assertNothingQueued();
        $this->assertSame(EmailStatus::Failed, $company->email->fresh()->status);
    }

    public function test_sending_is_refused_without_a_valid_test_recipient(): void
    {
        Mail::fake();
        foreach ([null, '', 'not-an-email'] as $value) {
            config(['outreach.test_recipient' => $value]);
            $this->assertFalse(app(LocalMailGuard::class)->status()['can_send']);
        }
        $this->expectException(MailSafetyException::class);
        app(LocalMailGuard::class)->assertSafe();
    }

    public function test_real_smtp_hosts_and_failover_transports_are_refused(): void
    {
        $guard = app(LocalMailGuard::class);
        config(['mail.mailers.prod' => ['transport' => 'smtp', 'host' => 'smtp.sendgrid.net']]);
        config(['mail.mailers.fallback' => ['transport' => 'failover', 'mailers' => ['smtp', 'log']]]);
        config(['mail.mailers.local' => ['transport' => 'smtp', 'host' => 'mailpit']]);
        config(['mail.mailers.loop' => ['transport' => 'smtp', 'host' => '127.0.0.1']]);

        config(['outreach.mailer' => 'prod']);
        $this->assertNotNull($guard->mailerProblem());
        config(['outreach.mailer' => 'fallback']);
        $this->assertNotNull($guard->mailerProblem());
        config(['outreach.mailer' => 'missing']);
        $this->assertNotNull($guard->mailerProblem());
        foreach (['local', 'loop', 'log', 'array'] as $ok) {
            config(['outreach.mailer' => $ok]);
            $this->assertNull($guard->mailerProblem(), $ok);
        }

        // A real SMTP host is refused end to end, and nothing is sent.
        Mail::fake();
        config(['outreach.mailer' => 'prod']);
        $company = $this->approved();
        $this->expectException(MailSafetyException::class);
        try {
            app(OutreachMailService::class)->send($company->email);
        } finally {
            Mail::assertNothingSent();
        }
    }

    public function test_unavailable_test_inbox_marks_email_failed_and_retry_works(): void
    {
        $company = $this->approved();
        Mail::shouldReceive('mailer')->once()->andThrow(new \RuntimeException('Connection refused'));

        $this->assertFalse(app(OutreachMailService::class)->send($company->email));
        $email = $company->email->fresh();
        $this->assertSame(EmailStatus::Failed, $email->status);
        $this->assertStringContainsString('Connection refused', $email->failure_message);
        $this->assertSame(EmailStatus::Failed, $company->fresh()->email_status);

        // Retry once the inbox is back.
        Mail::swap(new MailManager($this->app));
        Mail::fake();
        $this->assertTrue(app(OutreachMailService::class)->send($email));
        $this->assertSame(EmailStatus::Sent, $email->fresh()->status);
        $this->assertSame(2, $email->fresh()->attempts);
    }

    public function test_an_email_is_never_sent_twice(): void
    {
        Mail::fake();
        $email = $this->approved()->email;

        $this->assertTrue(app(OutreachMailService::class)->send($email));
        $this->assertFalse(app(OutreachMailService::class)->send($email->fresh()));
        SendTestEmailJob::dispatch($email->id);
        SendTestEmailJob::dispatch($email->id);

        Mail::assertSent(OutreachMessage::class, 1);
    }

    public function test_auto_send_is_off_by_default_and_when_on_still_only_reaches_the_test_inbox(): void
    {
        Mail::fake();
        $campaign = $this->campaign(['status' => CampaignStatus::Processing]);
        $this->company($campaign);
        app(CampaignService::class)->start($campaign);
        Mail::assertNothingSent();

        $auto = $this->campaign(['status' => CampaignStatus::Processing, 'auto_send' => true]);
        $this->company($auto, ['name' => 'Auto Co']);
        app(CampaignService::class)->start($auto);

        Mail::assertSent(OutreachMessage::class, fn ($m) => $m->hasTo('inbox@local.test') && ! $m->hasTo('jane@acme-plumbing.example'));
    }

    // ---- admin UI, auth -----------------------------------------------------------------------------------------

    public function test_admin_pages_require_staff(): void
    {
        $paths = ['', '/campaigns', '/companies', '/import', '/ai'];
        foreach ($paths as $p) {
            $this->get('/admin/outreach'.$p)->assertRedirect(route('login'));
        }
        $client = User::factory()->create(['role' => 'client']);
        $this->actingAs($client)->get('/admin/outreach')->assertForbidden();
    }

    public function test_every_admin_page_renders(): void
    {
        $company = $this->ready();
        $this->actingAs($this->staff());

        $urls = [
            route('admin.outreach.dashboard'), route('admin.outreach.campaigns.index'), route('admin.outreach.campaigns.create'),
            route('admin.outreach.campaigns.show', $company->campaign_id), route('admin.outreach.companies.index', ['q' => 'acme', 'sort' => 'name']),
            route('admin.outreach.companies.show', $company), route('admin.outreach.pages.show', $company), route('admin.outreach.pages.render', $company),
            route('admin.outreach.pages.compare', $company), route('admin.outreach.emails.show', $company), route('admin.outreach.imports.create'), route('admin.outreach.ai.show'),
        ];
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
        $this->get(route('admin.outreach.dashboard'))->assertSee('Test mode')->assertSee('inbox@local.test');
        $this->get(route('admin.outreach.emails.show', $company))->assertSee('Intended recipient')->assertSee('jane@acme-plumbing.example');
    }

    public function test_ai_settings_are_admin_only_and_never_expose_the_key(): void
    {
        config(['outreach.ai.gemini.api_key' => 'SECRET-KEY-123']);

        $this->actingAs($this->staff('staff'))->get(route('admin.outreach.ai.show'))->assertOk()->assertDontSee('SECRET-KEY-123');
        $this->post(route('admin.outreach.ai.test'))->assertForbidden();
        $this->put(route('admin.outreach.ai.update'), ['enabled' => 0])->assertForbidden();

        $this->actingAs($this->staff());
        $this->put(route('admin.outreach.ai.update'), ['enabled' => 0])->assertRedirect();
        $this->assertNotNull(app(AiGateway::class)->blockedReason());
        $this->get(route('admin.outreach.ai.show'))->assertDontSee('SECRET-KEY-123');
    }

    public function test_ai_settings_page_does_not_spend_quota_and_manual_test_does(): void
    {
        $this->actingAs($this->staff());
        $this->get(route('admin.outreach.ai.show'))->assertOk();
        $this->assertSame(0, AiRequest::count());

        $this->post(route('admin.outreach.ai.test'))->assertRedirect()->assertSessionHas('success');
        $this->assertSame(1, AiRequest::count());
    }

    public function test_landing_page_can_be_edited_and_approved_through_the_ui(): void
    {
        $company = $this->ready();
        $this->actingAs($this->staff());

        $payload = [
            'brand' => ['primary' => '#112233', 'accent' => '#ffcc00', 'font' => 'serif', 'tagline' => 'New tagline', 'logo_url' => ''],
            'seo' => ['title' => 'T', 'description' => 'D'],
            'sections' => ['hero' => ['enabled' => 1, 'data' => ['headline' => '<b>Edited</b> headline']], 'contact' => ['enabled' => 1, 'data' => []]],
        ];
        $this->put(route('admin.outreach.pages.update', $company), $payload)->assertRedirect()->assertSessionHas('success');

        $page = $company->landingPage->fresh();
        $this->assertSame('#112233', $page->config['brand']['primary']);
        $this->assertSame('Edited headline', collect($page->config['sections'])->firstWhere('type', 'hero')['data']['headline']);

        $this->post(route('admin.outreach.pages.approve', $company))->assertRedirect();
        $this->assertSame('approved', $page->fresh()->status->value);
    }

    public function test_company_list_search_filter_and_sort(): void
    {
        $this->actingAs($this->staff());
        $a = $this->company(null, ['name' => 'Alpha Co', 'country' => 'UK']);
        $b = $this->company(null, ['name' => 'Beta Co', 'country' => 'EG', 'domain' => 'beta.example']);

        $this->get(route('admin.outreach.companies.index', ['q' => 'beta']))->assertSee('Beta Co')->assertDontSee('Alpha Co');
        $this->get(route('admin.outreach.companies.index', ['sort' => 'name', 'dir' => 'asc']))->assertSeeInOrder(['Alpha Co', 'Beta Co']);
        $this->get(route('admin.outreach.companies.index', ['research' => 'completed']))->assertDontSee('Alpha Co');
    }
}
