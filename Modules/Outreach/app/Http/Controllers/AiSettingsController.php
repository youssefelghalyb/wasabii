<?php

namespace Modules\Outreach\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Outreach\AI\Services\AiGateway;
use Modules\Outreach\Support\LocalMailGuard;

class AiSettingsController extends Controller
{
    public function show(AiGateway $ai)
    {
        return view('outreach::admin.ai', ['ai' => $ai->stats(), 'mail' => app(LocalMailGuard::class)->status()]);
    }

    public function update(Request $request, AiGateway $ai)
    {
        $ai->setEnabled($request->boolean('enabled'));

        return back()->with('success', $request->boolean('enabled') ? 'AI processing enabled.' : 'AI processing disabled.');
    }

    /** Manual only: one tiny request, so merely opening the page never spends quota. */
    public function test(AiGateway $ai)
    {
        $result = $ai->testConnection();

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
