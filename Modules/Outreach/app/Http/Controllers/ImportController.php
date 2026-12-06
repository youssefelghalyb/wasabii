<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Outreach\Http\Requests\ConfirmImportRequest;
use Modules\Outreach\Http\Requests\UploadImportRequest;
use Modules\Outreach\Models\OutreachCampaign;
use Modules\Outreach\Models\OutreachImport;
use Modules\Outreach\Services\CampaignService;
use Modules\Outreach\Services\ImportService;

class ImportController extends Controller
{
    public function create(Request $request)
    {
        return view('outreach::admin.imports.create', [
            'campaign' => $request->integer('campaign') ? OutreachCampaign::find($request->integer('campaign')) : null,
            'columns' => ImportService::COLUMNS,
        ]);
    }

    public function sample(ImportService $imports)
    {
        $path = tempnam(sys_get_temp_dir(), 'tpl').'.xlsx';
        $imports->sampleTemplate($path);

        return response()->download($path, 'outreach-companies-sample.xlsx')->deleteFileAfterSend();
    }

    public function store(UploadImportRequest $request, ImportService $imports)
    {
        try {
            $import = $imports->preview($request->file('file'), $request->user()->id);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }
        if ($request->filled('campaign_id')) {
            $import->update(['campaign_id' => $request->integer('campaign_id')]);
        }

        return redirect()->route('admin.outreach.imports.show', $import);
    }

    public function show(OutreachImport $import)
    {
        abort_unless($import->status === 'preview', 404);

        return view('outreach::admin.imports.show', [
            'import' => $import, 'rows' => $import->rows()->paginate(config('outreach.import.max_rows')),
            'campaigns' => OutreachCampaign::whereIn('status', ['draft'])->latest()->get(),
        ]);
    }

    public function confirm(ConfirmImportRequest $request, OutreachImport $import, CampaignService $campaigns)
    {
        abort_unless($import->status === 'preview', 404);

        $campaign = $request->filled('campaign_id')
            ? OutreachCampaign::findOrFail($request->integer('campaign_id'))
            : $campaigns->create(['name' => $request->input('name')], $request->user()->id);

        // The selection covers every page of the preview, not just the visible one.
        $ids = collect($request->input('rows', []))->map(fn ($i) => (int) $i)->all();
        if (! $import->rows()->whereIn('id', $ids)->where('is_valid', true)->exists()) {
            return back()->withErrors(['rows' => 'Select at least one valid row to import.']);
        }

        $campaigns->confirmImport($import, $campaign, $ids);

        return redirect()->route('admin.outreach.campaigns.show', $campaign)->with('success', 'Import queued. Companies are being researched.');
    }

    public function destroy(OutreachImport $import)
    {
        $import->update(['status' => 'cancelled']);

        return redirect()->route('admin.outreach.dashboard')->with('success', 'Import discarded.');
    }
}
