<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Outreach\Http\Requests\LandingPageRequest;
use Modules\Outreach\Jobs\GenerateLandingPageJob;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\LandingConfigValidator;
use Modules\Outreach\Services\LandingPageService;
use Modules\Outreach\Services\PreviewService;

class LandingPageController extends Controller
{
    public function __construct(private LandingPageService $pages, private PreviewService $previews) {}

    public function show(OutreachCompany $company)
    {
        $company->load(['campaign', 'research', 'landingPage']);
        $page = $company->landingPage;

        return view('outreach::admin.pages.show', [
            'company' => $company, 'page' => $page, 'config' => $page?->config,
            'sections' => LandingConfigValidator::SECTIONS,
        ]);
    }

    /** Authenticated render used by the desktop/mobile iframes (preview works even before a public link exists). */
    public function render(OutreachCompany $company)
    {
        $page = $company->landingPage ?? abort(404);

        return response()->view('outreach::public.preview', ['config' => $page->config, 'contactEmail' => config('core.brand.email'), 'embedded' => true])
            ->header('X-Robots-Tag', 'noindex');
    }

    public function compare(OutreachCompany $company)
    {
        $company->load(['research', 'landingPage']);

        return view('outreach::admin.pages.compare', ['company' => $company, 'page' => $company->landingPage]);
    }

    public function update(LandingPageRequest $request, OutreachCompany $company)
    {
        $page = $company->landingPage ?? abort(404);
        $this->pages->saveConfig($page, $request->toConfig($page->config));

        return back()->with('success', 'Landing page saved. Review and approve it again.');
    }

    public function generate(OutreachCompany $company)
    {
        if (! $company->research) {
            return back()->with('error', 'Research must finish first.');
        }
        GenerateLandingPageJob::dispatch($company->id, true);

        return back()->with('success', 'Landing page regeneration queued.');
    }

    public function section(Request $request, OutreachCompany $company)
    {
        $data = $request->validate(['type' => ['required', 'in:'.implode(',', LandingConfigValidator::SECTIONS)]]);
        $page = $company->landingPage ?? abort(404);

        try {
            $this->pages->regenerateSection($page, $data['type']);
        } catch (\Throwable $e) {
            return back()->with('error', 'Could not regenerate the section: '.$e->getMessage());
        }

        return back()->with('success', ucfirst($data['type']).' section regenerated.');
    }

    public function approve(OutreachCompany $company)
    {
        $this->pages->approve($company->landingPage ?? abort(404));

        return back()->with('success', 'Landing page approved.');
    }

    public function link(Request $request, OutreachCompany $company, string $op)
    {
        $page = $company->landingPage ?? abort(404);
        match ($op) {
            'issue' => $this->previews->issue($page),
            'revoke' => $this->previews->revoke($page),
            'extend' => $this->previews->extend($page, max(1, min(365, $request->integer('days', 30)))),
        };

        return back()->with('success', match ($op) {
            'issue' => 'New preview link issued. The previous link no longer works.',
            'revoke' => 'Preview link revoked.',
            'extend' => 'Preview link extended.',
        });
    }
}
