<?php

namespace Modules\Outreach\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Outreach\Services\PreviewService;

/** Public, unauthenticated, rate-limited. Exposes only the validated page config; never research, notes or emails. */
class PreviewController extends Controller
{
    public function __invoke(string $token, PreviewService $previews)
    {
        $page = $previews->find($token);
        if (! $page) {
            return response()->view('outreach::public.unavailable', [], 404)->header('X-Robots-Tag', 'noindex');
        }
        $previews->recordView($page);

        return response()->view('outreach::public.preview', [
            'config' => $page->config,
            'contactEmail' => config('core.brand.email'),
        ])->withHeaders([
            'X-Robots-Tag' => 'noindex, nofollow, noarchive',
            'Referrer-Policy' => 'no-referrer',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
