<?php

namespace Modules\Outreach\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Modules\Outreach\AI\Contracts\AIProviderInterface;
use Modules\Outreach\AI\Providers\GeminiProvider;
use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\Research\Contracts\SearchProviderInterface;
use Modules\Outreach\Research\NullSearchProvider;
use Nwidart\Modules\Support\ModuleServiceProvider;

class OutreachServiceProvider extends ModuleServiceProvider
{
    protected string $name = 'Outreach';

    protected string $nameLower = 'outreach';

    /** @var string[] */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function boot(): void
    {
        parent::boot();

        RateLimiter::for('outreach-preview', fn (Request $r) => Limit::perMinute(config('outreach.preview.rate_limit_per_minute'))->by($r->ip()));
    }

    public function register(): void
    {
        parent::register();

        // Provider-independent AI: swap the concrete class here (or bind in tests) without touching services.
        $this->app->bind(AiGateway::class);
        $this->app->bind(AIProviderInterface::class, function () {
            return match (config('outreach.ai.provider')) {
                'gemini' => new GeminiProvider(config('outreach.ai.gemini')),
                default => throw new \InvalidArgumentException('Unsupported AI_PROVIDER "'.config('outreach.ai.provider').'".'),
            };
        });

        // Web research (search) is separate from text generation. "none" = analyse only supplied website + Excel data.
        $this->app->bind(SearchProviderInterface::class, fn () => new NullSearchProvider);
    }
}
