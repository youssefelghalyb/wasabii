<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\Models\GeneratedLandingPage;
use Modules\Outreach\Models\OutreachCampaign;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Models\OutreachEmail;

class DashboardController extends Controller
{
    public function __invoke(AiGateway $ai)
    {
        $stats = [
            'campaigns' => OutreachCampaign::count(),
            'companies' => OutreachCompany::count(),
            'researched' => OutreachCompany::where('research_status', 'completed')->count(),
            'pages' => OutreachCompany::where('landing_status', 'completed')->count(),
            'drafts' => OutreachEmail::where('status', 'draft')->count(),
            'approved' => OutreachEmail::where('status', 'approved')->count(),
            'sent' => OutreachEmail::where('status', 'sent')->count(),
            'failed' => OutreachCompany::where(fn ($q) => $q->where('research_status', 'failed')->orWhere('landing_status', 'failed')->orWhere('email_status', 'failed'))->count(),
            'views' => (int) GeneratedLandingPage::sum('preview_views'),
        ];

        return view('outreach::admin.dashboard', [
            'stats' => $stats,
            'campaigns' => OutreachCampaign::withCount('companies')->latest()->limit(6)->get(),
            'failures' => OutreachCompany::with('campaign')->whereNotNull('failure_message')->latest('updated_at')->limit(6)->get(),
            'ai' => $ai->stats(),
        ]);
    }
}
