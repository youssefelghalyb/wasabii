<?php

namespace Modules\Client\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Core\Models\Project;

class ProjectController extends Controller
{
    use Concerns;

    public function index()
    {
        $projects = Project::forClient($this->clientId())->with('manager')->latest()->get();

        return view('client::projects.index', compact('projects'));
    }

    public function show(string $slug)
    {
        $project = $this->projectBySlug($slug);
        $project->load([
            'manager', 'updates.author', 'changeRequests',
            'phases.tasks' => fn ($q) => $q->where('visible_to_client', true),
            'invoices' => fn ($q) => $q->visibleToClient(),
        ]);

        return view('client::projects.show', compact('project'));
    }
}
