<?php

namespace Modules\Outreach\AI\Providers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Modules\Outreach\AI\Contracts\AIProviderInterface;
use Modules\Outreach\AI\Exceptions\AiPermanentException;
use Modules\Outreach\AI\Exceptions\AiQuotaExhaustedException;
use Modules\Outreach\AI\Exceptions\AiRateLimitedException;
use Modules\Outreach\AI\Exceptions\AiTemporaryException;

/**
 * Google Gemini (Generative Language API, generateContent). The API key is sent in a header,
 * never in the URL, and is never logged or included in exception messages.
 */
class GeminiProvider implements AIProviderInterface
{
    public function __construct(private array $config) {}

    public function name(): string
    {
        return 'gemini';
    }

    public function model(): string
    {
        return (string) ($this->config['model'] ?? '');
    }

    public function generateJson(string $system, string $prompt, string $purpose = 'generic'): array
    {
        $payload = [
            'systemInstruction' => ['parts' => [['text' => $system]]],
            'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
            'generationConfig' => ['responseMimeType' => 'application/json', 'temperature' => 0.4],
        ];

        $text = $this->send($payload);
        $data = $this->decodeJson($text);

        if (! is_array($data)) {
            throw new AiPermanentException('The model did not return a JSON object.');
        }

        return $data;
    }

    public function ping(): string
    {
        $text = $this->send([
            'contents' => [['role' => 'user', 'parts' => [['text' => 'Reply with the single word: ok']]]],
            'generationConfig' => ['temperature' => 0, 'maxOutputTokens' => 16],
        ]);

        return trim($text);
    }

    private function send(array $payload): string
    {
        $key = $this->config['api_key'] ?? null;
        if (blank($key)) {
            throw new AiPermanentException('GEMINI_API_KEY is not configured.');
        }
        if (blank($this->model())) {
            throw new AiPermanentException('GEMINI_MODEL is not configured.');
        }

        $url = rtrim($this->config['base_url'], '/').'/models/'.rawurlencode($this->model()).':generateContent';

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $key])
                ->acceptJson()->asJson()
                ->timeout((int) ($this->config['timeout'] ?? 60))
                ->post($url, $payload);
        } catch (ConnectionException) {
            throw new AiTemporaryException('Could not reach the Gemini API (timeout or network error).');
        }

        if ($response->failed()) {
            $this->throwForFailure($response);
        }

        $body = $response->json();
        $candidate = $body['candidates'][0] ?? null;

        if (($body['promptFeedback']['blockReason'] ?? null) !== null) {
            throw new AiPermanentException('The prompt was blocked by the provider ('.$body['promptFeedback']['blockReason'].').');
        }
        if (! $candidate) {
            throw new AiTemporaryException('Gemini returned no candidates.');
        }
        if (in_array($candidate['finishReason'] ?? '', ['SAFETY', 'RECITATION', 'PROHIBITED_CONTENT'], true)) {
            throw new AiPermanentException('The response was blocked by the provider ('.$candidate['finishReason'].').');
        }

        $parts = $candidate['content']['parts'] ?? [];
        $text = collect($parts)->pluck('text')->filter()->implode('');

        if ($text === '') {
            throw new AiTemporaryException('Gemini returned an empty response.');
        }

        return $text;
    }

    private function throwForFailure(Response $response): never
    {
        $status = $response->status();
        $error = $response->json('error') ?? [];
        $message = (string) ($error['message'] ?? 'Request failed');
        $safe = 'Gemini API error '.$status.': '.mb_substr(preg_replace('/key=[^&\s]+/i', 'key=***', $message), 0, 300);

        if ($status === 429) {
            // Daily quota exhaustion must not be retried; per-minute limits can be.
            $haystack = strtolower($message.' '.json_encode($error['details'] ?? []));
            if (str_contains($haystack, 'perday') || str_contains($haystack, 'per day') || str_contains($haystack, 'daily')) {
                throw new AiQuotaExhaustedException($safe);
            }

            throw new AiRateLimitedException($safe, $this->retryDelay($response, $error));
        }

        if ($status >= 500 || $status === 408) {
            throw new AiTemporaryException($safe);
        }

        throw new AiPermanentException($safe);
    }

    private function retryDelay(Response $response, array $error): int
    {
        if ($header = $response->header('Retry-After')) {
            return max(5, (int) $header);
        }
        foreach ($error['details'] ?? [] as $detail) {
            if (isset($detail['retryDelay']) && preg_match('/(\d+)/', (string) $detail['retryDelay'], $m)) {
                return max(5, (int) $m[1]);
            }
        }

        return 30;
    }

    private function decodeJson(string $text): mixed
    {
        $text = trim($text);
        $text = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $text);

        $data = json_decode($text, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new AiPermanentException('The model returned invalid JSON.');
        }

        return $data;
    }
}
