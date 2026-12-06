<?php

namespace Modules\Outreach\Research;

use Modules\Outreach\Research\Contracts\SearchProviderInterface;

/** Default: no external search. Research then relies on the Excel data and the company's own website. */
class NullSearchProvider implements SearchProviderInterface
{
    public function name(): string
    {
        return 'none';
    }

    public function search(string $query): array
    {
        return [];
    }
}
