<?php

namespace Modules\Outreach\AI\Services;

use Illuminate\Contracts\Cache\Lock;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Modules\Outreach\AI\Contracts\AIProviderInterface;
use Modules\Outreach\AI\Exceptions\AiDisabledException;
use Modules\Outreach\AI\Exceptions\AiException;
use Modules\Outreach\AI\Exceptions\AiQuotaExhaustedException;
use Modules\Outreach\AI\Exceptions\AiRateLimitedException;
use Modules\Outreach\Models\AiRequest;
use Modules\Outreach\Models\OutreachSetting;

/**
 * Every AI call in the module goes through here. It enforces the free-tier guard rails:
 * enable switch, daily request limit, concurrency limit, a pause after quota exhaustion,
 * response caching, and a usage ledger. It never switches provider on its own.
 */
class AiGateway
{
    public function __construct(private AIProviderInterface $provider) {}

    public function provider(): AIProviderInterface
    {
        return $this->provider;
    }

    /** @return array<string, mixed> */
    public function generateJson(string $system, string $prompt, string $purpose, bool $fresh = false): array
    {
        $cacheKey = 'outreach:ai:'.sha1($this->provider->name().$this->provider->model().$system.$prompt);

        if (! $fresh && ($cached = Cache::get($cacheKey)) !== null) {
            return $cached;
        }

        $this->guard();

        $slot = $this->acquireSlot();
        try {
            $result = $this->provider->generateJson($system, $prompt, $purpose);
            $this->record($purpose, 'success');
        } catch (AiException $e) {
            $this->recordFailure($purpose, $e);
            throw $e;
        } finally {
            $slot?->release();
        }

        Cache::put($cacheKey, $result, now()->addDay());

        return $result;
    }

    /** Admin-initiated connection test. Consumes one request. */
    public function testConnection(): array
    {
        try {
            $this->guard();
            $slot = $this->acquireSlot();
            try {
                $reply = $this->provider->ping();
                $this->record('connection_test', 'success');
            } finally {
                $slot?->release();
            }
            OutreachSetting::put('ai_last_test', ['ok' => true, 'at' => now()->toIso8601String(), 'message' => 'Connected. Model replied: '.mb_substr($reply, 0, 40)]);
        } catch (AiException $e) {
            if (! $e instanceof AiDisabledException) {
                $this->recordFailure('connection_test', $e);
            }
            OutreachSetting::put('ai_last_test', ['ok' => false, 'at' => now()->toIso8601String(), 'message' => $e->getMessage()]);
        }

        return OutreachSetting::get('ai_last_test');
    }

    public function isEnabled(): bool
    {
        return (bool) OutreachSetting::get('ai_enabled', config('outreach.ai.enabled'));
    }

    public function setEnabled(bool $enabled): void
    {
        OutreachSetting::put('ai_enabled', $enabled);
        if ($enabled) {
            OutreachSetting::put('ai_paused_until', null);
            OutreachSetting::put('ai_paused_reason', null);
        }
    }

    public function pausedUntil(): ?Carbon
    {
        $v = OutreachSetting::get('ai_paused_until');

        return $v && ($d = Carbon::parse($v))->isFuture() ? $d : null;
    }

    public function dailyUsed(): int
    {
        return AiRequest::where('created_at', '>=', now()->startOfDay())->count();
    }

    public function dailyLimit(): int
    {
        return (int) config('outreach.ai.daily_request_limit');
    }

    public function keyConfigured(): bool
    {
        return filled(config('outreach.ai.gemini.api_key')) || $this->provider->name() === 'fake';
    }

    /** Message shown on the dashboard when AI work is paused, otherwise null. */
    public function blockedReason(): ?string
    {
        if (! $this->isEnabled()) {
            return 'AI processing is disabled in AI settings.';
        }
        if ($until = $this->pausedUntil()) {
            return (string) (OutreachSetting::get('ai_paused_reason') ?: 'AI quota exhausted.').' AI processing is paused until '.$until->format('M j, H:i').'.';
        }
        if ($this->dailyUsed() >= $this->dailyLimit()) {
            return 'Daily AI request limit ('.$this->dailyLimit().') reached. AI processing resumes tomorrow, or raise AI_DAILY_REQUEST_LIMIT if your plan allows.';
        }

        return null;
    }

    /** @return array<string, mixed> */
    public function stats(): array
    {
        $today = now()->startOfDay();
        $q = AiRequest::query();

        return [
            'provider' => $this->provider->name(),
            'model' => $this->provider->model(),
            'enabled' => $this->isEnabled(),
            'key_configured' => $this->keyConfigured(),
            'used' => $this->dailyUsed(),
            'limit' => $this->dailyLimit(),
            'remaining' => max(0, $this->dailyLimit() - $this->dailyUsed()),
            'failed_today' => (clone $q)->where('created_at', '>=', $today)->where('status', '!=', 'success')->count(),
            'rate_limited_today' => (clone $q)->where('created_at', '>=', $today)->where('status', 'rate_limited')->count(),
            'last_success' => (clone $q)->where('status', 'success')->max('created_at'),
            'blocked_reason' => $this->blockedReason(),
            'last_test' => OutreachSetting::get('ai_last_test'),
            'max_concurrent' => (int) config('outreach.ai.max_concurrent_requests'),
            'web_research' => (bool) config('outreach.ai.web_research'),
        ];
    }

    private function guard(): void
    {
        if ($reason = $this->blockedReason()) {
            throw (! $this->isEnabled() || $this->pausedUntil()) ? new AiDisabledException($reason) : new AiQuotaExhaustedException($reason);
        }
    }

    private function acquireSlot(): ?Lock
    {
        $max = max(1, (int) config('outreach.ai.max_concurrent_requests'));
        for ($i = 1; $i <= $max; $i++) {
            $lock = Cache::lock('outreach:ai:slot:'.$i, 120);
            if ($lock->get()) {
                return $lock;
            }
        }

        throw new AiRateLimitedException('All AI request slots are busy ('.$max.' concurrent allowed).', 5);
    }

    private function record(string $purpose, string $status, ?int $http = null, ?string $error = null): void
    {
        AiRequest::create([
            'provider' => $this->provider->name(), 'model' => $this->provider->model(), 'purpose' => $purpose,
            'status' => $status, 'http_status' => $http, 'error' => $error ? mb_substr($error, 0, 500) : null,
        ]);
    }

    private function recordFailure(string $purpose, AiException $e): void
    {
        // A busy-slot rejection never reached the provider, so it must not count against the daily quota.
        if ($e instanceof AiRateLimitedException && str_contains($e->getMessage(), 'slots are busy')) {
            return;
        }

        $status = match (true) {
            $e instanceof AiQuotaExhaustedException => 'quota_exhausted',
            $e instanceof AiRateLimitedException => 'rate_limited',
            default => 'failed',
        };
        $this->record($purpose, $status, null, $e->getMessage());

        if ($e instanceof AiQuotaExhaustedException) {
            OutreachSetting::put('ai_paused_until', now()->addDay()->startOfDay()->toIso8601String());
            OutreachSetting::put('ai_paused_reason', 'Provider quota exhausted.');
        }
    }
}
