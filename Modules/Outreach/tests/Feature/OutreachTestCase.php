<?php

namespace Modules\Outreach\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Core\Enums\UserRole;
use Modules\Outreach\AI\Contracts\AIProviderInterface;
use Modules\Outreach\AI\Providers\FakeAIProvider;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Models\OutreachCampaign;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Research\SafeHttpFetcher;
use Tests\TestCase;

/** Fetcher stub: tests never touch the network or DNS. */
class StubFetcher extends SafeHttpFetcher
{
    public array $pages = [];

    public function fetch(string $url): ?array
    {
        return isset($this->pages[$url]) ? ['url' => $url, 'html' => $this->pages[$url]] : null;
    }
}

abstract class OutreachTestCase extends TestCase
{
    use RefreshDatabase;

    protected FakeAIProvider $ai;

    protected StubFetcher $fetcher;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'outreach.test_mode' => true, 'outreach.test_recipient' => 'inbox@local.test', 'outreach.mailer' => null,
            'outreach.ai.daily_request_limit' => 100, 'outreach.ai.max_concurrent_requests' => 2,
            'outreach.ai.web_research' => true, 'outreach.ai.gemini.api_key' => 'test-key',
        ]);
        $this->ai = (new FakeAIProvider)->using(fn (string $purpose) => $this->defaultResponse($purpose));
        $this->app->instance(AIProviderInterface::class, $this->ai);
        $this->fetcher = new StubFetcher;
        $this->app->instance(SafeHttpFetcher::class, $this->fetcher);
    }

    protected function defaultResponse(string $purpose): array
    {
        return match ($purpose) {
            'research' => [
                'summary' => 'A family-run plumbing company serving London.', 'industry' => 'Plumbing',
                'services' => ['Boiler repair', 'Emergency call-outs'], 'target_audience' => 'Homeowners', 'tone' => 'friendly',
                'differentiators' => ['24/7 service'], 'existing_website' => ['strengths' => ['Clear phone number'], 'weaknesses' => ['Not mobile friendly']],
                'opportunities' => ['Online booking'], 'projects' => [], 'testimonials' => [['quote' => 'Totally invented praise that is not in the source.', 'author' => 'Nobody']], 'unknown' => ['Team size'],
            ],
            'landing_page' => [
                'brand' => ['tagline' => 'Plumbing you can trust', 'font' => 'sans'], 'seo' => ['title' => 'Acme Plumbing', 'description' => 'Boiler repair in London'],
                'sections' => [
                    ['type' => 'hero', 'data' => ['headline' => 'Fast, friendly plumbing', 'subheadline' => 'Boiler repair and emergency call-outs.', 'cta_label' => 'Get a quote']],
                    ['type' => 'about', 'data' => ['title' => 'About', 'body' => 'Family run.']],
                    ['type' => 'services', 'data' => ['title' => 'Services', 'items' => [['title' => 'Boiler repair', 'description' => 'Same day.']]]],
                    ['type' => 'testimonials', 'data' => ['items' => [['quote' => 'Invented', 'author' => 'X']]]],
                    ['type' => 'contact', 'data' => ['title' => 'Contact', 'body' => 'Say hello.']],
                ],
            ],
            'email' => ['subject' => 'A website idea for Acme Plumbing', 'body' => "Hi Jane,\n\nWe sketched a free website concept for Acme Plumbing: [PREVIEW_URL]\n\nBest,\nWassabii"],
            default => [],
        };
    }

    protected function staff(string $role = 'admin'): User
    {
        return User::factory()->create(['role' => $role === 'admin' ? UserRole::Admin : UserRole::Team]);
    }

    protected function campaign(array $attrs = []): OutreachCampaign
    {
        return OutreachCampaign::create($attrs + ['name' => 'Test campaign', 'status' => CampaignStatus::Draft]);
    }

    protected function company(?OutreachCampaign $campaign = null, array $attrs = []): OutreachCompany
    {
        $company = OutreachCompany::create($attrs + [
            'campaign_id' => ($campaign ?? $this->campaign())->id, 'name' => 'Acme Plumbing', 'website' => 'https://acme-plumbing.example', 'domain' => 'acme-plumbing.example',
            'industry' => 'Plumbing', 'country' => 'UK', 'notes' => 'INTERNAL: do not leak',
        ]);
        $company->contacts()->create(['name' => 'Jane Doe', 'email' => 'jane@acme-plumbing.example', 'is_primary' => true]);

        return $company;
    }
}
