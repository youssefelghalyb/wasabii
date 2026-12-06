<?php

namespace Modules\Outreach\AI\Providers;

use Closure;
use Modules\Outreach\AI\Contracts\AIProviderInterface;

/**
 * Deterministic provider for automated tests and offline demos. Responses are queued
 * per purpose (or by a resolver closure). Never performs network calls.
 */
class FakeAIProvider implements AIProviderInterface
{
    /** @var array<string, array<int, array|\Throwable>> */
    private array $queue = [];

    private ?Closure $resolver = null;

    /** @var array<int, array{purpose:string, system:string, prompt:string}> */
    public array $calls = [];

    public function push(string $purpose, array|\Throwable $response): self
    {
        $this->queue[$purpose][] = $response;

        return $this;
    }

    public function using(Closure $resolver): self
    {
        $this->resolver = $resolver;

        return $this;
    }

    public function name(): string
    {
        return 'fake';
    }

    public function model(): string
    {
        return 'fake-model';
    }

    public function generateJson(string $system, string $prompt, string $purpose = 'generic'): array
    {
        $this->calls[] = compact('purpose', 'system', 'prompt');

        $next = $this->queue[$purpose][0] ?? null;
        if ($next !== null) {
            array_shift($this->queue[$purpose]);
        } elseif ($this->resolver) {
            $next = ($this->resolver)($purpose, $prompt);
        }

        if ($next instanceof \Throwable) {
            throw $next;
        }

        return $next ?? [];
    }

    public function ping(): string
    {
        return 'ok';
    }
}
