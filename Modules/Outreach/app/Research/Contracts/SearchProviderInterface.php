<?php

namespace Modules\Outreach\Research\Contracts;

/**
 * Web research is intentionally separate from AI text generation. Implement this to plug in
 * any search/lookup API (Brave, SerpAPI, Bing, ...). It must return plain text snippets about the company.
 */
interface SearchProviderInterface
{
    public function name(): string;

    /**
     * @return array<int, array{title:string, url:string, snippet:string}>
     */
    public function search(string $query): array;
}
