<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Enums\EmailStatus;
use Modules\Outreach\Http\Requests\CampaignRequest;
use Modules\Outreach\Models\OutreachCampaign;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\EmailGenerationService;

class CampaignController extends Controller
{
    public function __construct(private CampaignService $campaigns) {}

    public function index(Request $request)
    {
        $campaigns = OutreachCampaign::withCount('companies')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', '%'.$s.'%'))
            ->latest()->paginate(12)->withQueryString();

        return view('outreach::admin.campaigns.index', ['campaigns' => $campaigns, 'statuses' => CampaignStatus::options()]);
    }

    public function create()
    {
        return view('outreach::admin.campaigns.create');
    }

    public function store(CampaignRequest $request)
    {
        $campaign = $this->campaigns->create($request->validated(), $request->user()->id);

        return redirect()->route('admin.outreach.imports.create', ['campaign' => $campaign->id])->with('success', 'Campaign created. Now import its companies.');
    }

    public function show(OutreachCampaign $campaign, Request $request)
    {
        $companies = $campaign->companies()->with(['primaryContact', 'landingPage', 'email'])->orderBy('name')->paginate(25)->withQueryString();

        return view('outreach::admin.campaigns.show', [
            'campaign' => $campaign, 'progress' => $campaign->progress(), 'companies' => $companies,
            'logs' => $campaign->logs()->limit(15)->get(),
        ]);
    }

    public function action(OutreachCampaign $campaign, string $action)
    {
        try {
            $message = match ($action) {
                'start' => $this->campaigns->start($campaign) ?? 'Campaign started.',
                'pause' => $this->campaigns->pause($campaign) ?? 'Campaign paused. Running jobs finish; no new work starts.',
                'resume' => $this->campaigns->resume($campaign) ?? 'Campaign resumed.',
                'cancel' => $this->campaigns->cancel($campaign) ?? 'Campaign cancelled.',
                'retry' => $this->campaigns->retryFailed($campaign).' failed item(s) re-queued.',
                'send-approved' => $this->campaigns->sendApproved($campaign).' approved email(s) queued for the TEST inbox.',
                'approve-all' => $this->approveAll($campaign),
            };
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $message);
    }

    public function destroy(OutreachCampaign $campaign)
    {
        if ($campaign->status->isActive()) {
            return back()->with('error', 'Pause or cancel the campaign before deleting it.');
        }
        $campaign->delete();

        return redirect()->route('admin.outreach.campaigns.index')->with('success', 'Campaign deleted.');
    }

    private function approveAll(OutreachCampaign $campaign): string
    {
        $emails = app(EmailGenerationService::class);
        $n = 0;
        foreach ($campaign->companies()->with('email')->get() as $company) {
            if ($company->email && $company->email->status === EmailStatus::Draft) {
                $emails->approve($company->email);
                $n++;
            }
        }

        return "$n email draft(s) approved.";
    }
}
