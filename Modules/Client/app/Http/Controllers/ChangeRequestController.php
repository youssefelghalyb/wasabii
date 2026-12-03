<?php

namespace Modules\Client\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\ChangeRequestType;
use Modules\Core\Enums\TaskPriority;
use Modules\Core\Models\ChangeRequest;
use Modules\Core\Models\Project;
use Modules\Core\Services\ChangeRequestService;

class ChangeRequestController extends Controller
{
    use Concerns;

    public function index()
    {
        $projects = Project::forClient($this->clientId())->get(['id', 'title', 'slug']);
        $requests = ChangeRequest::whereIn('project_id', $projects->pluck('id'))->with('project')->latest()->get();

        return view('client::requests.index', compact('requests', 'projects'));
    }

    public function show($id)
    {
        $request = $this->requestById($id)->load(['project', 'requester']);

        return view('client::requests.show', ['changeRequest' => $request]);
    }

    public function store(Request $request, string $slug, ChangeRequestService $service)
    {
        $project = $this->projectBySlug($slug);
        $data = $request->validate([
            'title' => ['required', 'max:180'],
            'description' => ['required', 'min:10', 'max:5000'],
            'type' => ['required', Rule::enum(ChangeRequestType::class)],
            'priority' => ['required', Rule::enum(TaskPriority::class)],
        ]);

        $service->submit($project, $request->user(), $data);

        return redirect()->to(url()->previous())->with('success', 'Request sent. We will get back to you soon.');
    }
}
