<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Outreach\Jobs\ResearchCompanyJob;
use Modules\Outreach\Models\OutreachCampaign;
use Modules\Outreach\Models\OutreachCompany;
use Modules\Outreach\Services\CampaignService;

class CompanyController extends Controller
{
    private const SORTS = ['name' => 'name', 'created' => 'created_at', 'country' => 'country', 'industry' => 'industry', 'updated' => 'updated_at'];

    public function index(Request $request)
    {
        $sort = self::SORTS[$request->input('sort')] ?? 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $companies = OutreachCompany::with(['campaign', 'primaryContact', 'landingPage'])
            ->when($request->campaign, fn ($q, $c) => $q->where('campaign_id', $c))
            ->when($request->research, fn ($q, $s) => $q->where('research_status', $s))
            ->when($request->page_status, fn ($q, $s) => $q->where('landing_status', $s))
            ->when($request->email, fn ($q, $s) => $q->where('email_status', $s))
            ->when($request->q, function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%$term%")->orWhere('domain', 'like', "%$term%")->orWhere('industry', 'like', "%$term%")
                    ->orWhereHas('contacts', fn ($c) => $c->where('email', 'like', "%$term%")->orWhere('name', 'like', "%$term%")));
            })
            ->orderBy($sort, $dir)->paginate(20)->withQueryString();

        return view('outreach::admin.companies.index', ['companies' => $companies, 'campaigns' => OutreachCampaign::orderBy('name')->get(['id', 'name'])]);
    }

    public function show(OutreachCompany $company)
    {
        $company->load(['campaign', 'contacts', 'research', 'landingPage', 'email.logs']);

        return view('outreach::admin.companies.show', ['company' => $company, 'logs' => $company->logs()->limit(25)->get()]);
    }

    public function retry(OutreachCompany $company, CampaignService $campaigns)
    {
        $campaigns->retryCompany($company);

        return back()->with('success', 'Retry queued.');
    }

    /** Explicit re-research (costs an AI request). */
    public function research(OutreachCompany $company)
    {
        ResearchCompanyJob::dispatch($company->id, true);

        return back()->with('success', 'Research re-queued.');
    }

    public function destroy(OutreachCompany $company)
    {
        $campaign = $company->campaign;
        $company->delete();

        return redirect()->route('admin.outreach.campaigns.show', $campaign)->with('success', 'Company removed.');
    }
}
