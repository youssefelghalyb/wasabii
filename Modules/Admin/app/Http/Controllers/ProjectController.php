<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\ProjectRequest;
use Modules\Core\Models\Client;
use Modules\Core\Models\Project;
use Modules\Core\Services\ProjectService;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $projects) {}

    public function index(Request $request)
    {
        $projects = Project::with(['client', 'manager'])
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%$s%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->client, fn ($q, $c) => $q->where('client_id', $c))
            ->latest()->paginate(12)->withQueryString();

        return view('admin::projects.index', ['projects' => $projects, 'clients' => Client::orderBy('company')->get(['id', 'company'])]);
    }

    public function create(Request $request)
    {
        return view('admin::projects.form', [
            'project' => new Project(['client_id' => $request->client, 'type' => 'software', 'status' => 'planning']),
            'clients' => Client::orderBy('company')->get(), 'staff' => User::staff()->get(), 'isNew' => true,
        ]);
    }

    public function store(ProjectRequest $request)
    {
        $data = $request->safe()->except(['use_template', 'notify_client']);
        $project = $this->projects->create($data, $request->boolean('use_template'), $request->boolean('notify_client'));

        return redirect()->route('admin.projects.show', $project)->with('success', 'Project created — plan its phases and tasks below.');
    }

    public function show(Project $project)
    {
        $project->load(['client', 'manager', 'phases.tasks.assignee', 'updates.author', 'changeRequests.requester', 'invoices']);

        return view('admin::projects.show', ['project' => $project, 'staff' => User::staff()->get()]);
    }

    public function edit(Project $project)
    {
        return view('admin::projects.form', ['project' => $project, 'clients' => Client::orderBy('company')->get(), 'staff' => User::staff()->get(), 'isNew' => false]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $this->projects->update($project, $request->safe()->except(['use_template', 'notify_client']));

        return redirect()->route('admin.projects.show', $project)->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $this->projects->delete($project);

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }
}
