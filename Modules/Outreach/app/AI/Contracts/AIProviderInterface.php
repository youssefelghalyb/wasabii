<?php

namespace Modules\Outreach\AI\Contracts;

/**
 * Provider-independent AI contract. Controllers, jobs and services depend on this
 * interface only, so Gemini can be swapped for another provider without touching the module.
 */
interface AIProviderInterface
{
    public function name(): string;

    public function model(): string;

    /**
     * Ask the model for a JSON object. Implementations must return the decoded array
     * and throw an AiException subclass on failure.
     *
     * @return array<string, mixed>
     */
    public function generateJson(string $system, string $prompt, string $purpose = 'generic'): array;

    /** Minimal request used by the admin "test connection" button. Returns the model's short reply. */
    public function ping(): string;
}
