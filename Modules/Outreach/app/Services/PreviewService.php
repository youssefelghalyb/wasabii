<?php

namespace Modules\Outreach\Services;

use Modules\Outreach\Models\GeneratedLandingPage;

class PreviewService
{
    /** Issue (or re-issue) a fresh random token. The previous token stops working immediately. */
    public function issue(GeneratedLandingPage $page, ?int $days = null): GeneratedLandingPage
    {
        $days ??= (int) ($page->company->campaign->preview_days ?? config('outreach.preview.default_days'));
        $page->forceFill([
            'preview_token' => GeneratedLandingPage::newToken(),
            'preview_expires_at' => $days > 0 ? now()->addDays($days) : null,
            'preview_revoked_at' => null,
        ])->save();

        return $page;
    }

    public function ensure(GeneratedLandingPage $page): GeneratedLandingPage
    {
        return $page->isPreviewActive() ? $page : $this->issue($page);
    }

    public function revoke(GeneratedLandingPage $page): void
    {
        $page->forceFill(['preview_revoked_at' => now()])->save();
    }

    public function extend(GeneratedLandingPage $page, int $days): void
    {
        $page->forceFill(['preview_expires_at' => now()->addDays($days), 'preview_revoked_at' => null])->save();
    }

    public function find(string $token): ?GeneratedLandingPage
    {
        if (! preg_match('/^[A-Za-z0-9]{48}$/', $token)) {
            return null;
        }
        $page = GeneratedLandingPage::where('preview_token', $token)->first();

        return $page && $page->isPreviewActive() ? $page : null;
    }

    public function recordView(GeneratedLandingPage $page): void
    {
        GeneratedLandingPage::whereKey($page->id)->update([
            'preview_views' => \DB::raw('preview_views + 1'),
            'last_viewed_at' => now(),
            'first_viewed_at' => $page->first_viewed_at ?? now(),
        ]);
    }
}
