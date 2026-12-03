<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\ChangeRequestStatus;
use Modules\Core\Models\ChangeRequest;
use Modules\Core\Services\ChangeRequestService;

class ChangeRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = ChangeRequest::with(['project.client', 'requester'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 WHEN 'in_progress' THEN 2 ELSE 3 END")
            ->latest()->paginate(15)->withQueryString();

        return view('admin::requests.index', compact('requests'));
    }

    public function respond(Request $request, ChangeRequest $changeRequest, ChangeRequestService $service)
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(ChangeRequestStatus::class)],
            'admin_response' => ['nullable', 'max:3000'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
        ]);
        $service->respond($changeRequest, $data);

        return back()->with('success', 'Response saved and the client was notified.');
    }
}
