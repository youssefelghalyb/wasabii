<?php

namespace Modules\Outreach\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Outreach\Enums\CampaignStatus;
use Modules\Outreach\Models\OutreachImport;
use Modules\Outreach\Services\CampaignService;

class ImportCompaniesJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public int $importId) {}

    public function handle(CampaignService $campaigns): void
    {
        $import = OutreachImport::with('campaign')->findOrFail($this->importId);
        $campaign = $import->campaign;
        if ($campaign->status !== CampaignStatus::Importing) {
            return;
        }

        try {
            $campaigns->createCompanies($import);
            $campaigns->start($campaign);
        } catch (\Throwable $e) {
            $campaigns->transition($campaign, CampaignStatus::Failed, 'Import failed: '.$e->getMessage());
        }
    }
}
