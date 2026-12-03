<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\PhaseStatus;
use Modules\Core\Enums\TaskPriority;
use Modules\Core\Enums\TaskStatus;
use Modules\Core\Models\Project;
use Modules\Core\Models\ProjectPhase;
use Modules\Core\Models\ProjectTask;
use Modules\Core\Services\ProjectPlanService;
use Modules\Core\Services\ProjectService;

/** Phases, tasks and progress updates of a project (the "mini project management" layer). */
class PlanController extends Controller
{
    public function __construct(private ProjectPlanService $plan, private ProjectService $projects) {}

    public function storePhase(Request $request, Project $project)
    {
        $this->plan->addPhase($project, $this->phaseData($request));

        return $this->back($project, 'plan', 'Phase added.');
    }

    public function updatePhase(Request $request, Project $project, ProjectPhase $phase)
    {
        abort_unless($phase->project_id === $project->id, 404);
        $this->plan->updatePhase($phase, $this->phaseData($request));

        return $this->back($project, 'plan', 'Phase updated.');
    }

    public function destroyPhase(Project $project, ProjectPhase $phase)
    {
        abort_unless($phase->project_id === $project->id, 404);
        $this->plan->deletePhase($phase);

        return $this->back($project, 'plan', 'Phase removed.');
    }

    public function movePhase(Project $project, ProjectPhase $phase, string $direction)
    {
        abort_unless($phase->project_id === $project->id, 404);
        $this->plan->movePhase($phase, $direction);

        return $this->back($project, 'plan');
    }

    public function storeTask(Request $request, Project $project)
    {
        $this->plan->addTask($project, $this->taskData($request, $project));

        return $this->back($project, 'plan', 'Task added.');
    }

    public function updateTask(Request $request, Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);
        $this->plan->updateTask($task, $this->taskData($request, $project));

        return $this->back($project, 'plan', 'Task updated.');
    }

    public function taskStatus(Request $request, Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);
        $data = $request->validate(['status' => ['required', Rule::enum(TaskStatus::class)]]);
        $this->plan->setTaskStatus($task, TaskStatus::from($data['status']));

        return $this->back($project, 'plan');
    }

    public function destroyTask(Project $project, ProjectTask $task)
    {
        abort_unless($task->project_id === $project->id, 404);
        $this->plan->deleteTask($task);

        return $this->back($project, 'plan', 'Task removed.');
    }

    public function storeUpdate(Request $request, Project $project)
    {
        $data = $request->validate(['title' => ['required', 'max:160'], 'body' => ['nullable', 'max:5000'], 'notify_client' => ['nullable', 'boolean']]);
        $this->projects->postUpdate($project, $request->user(), $data);

        return $this->back($project, 'updates', 'Update posted'.($request->boolean('notify_client') ? ' and emailed to the client.' : '.'));
    }

    private function phaseData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'max:160'], 'description' => ['nullable', 'max:1000'],
            'status' => ['required', Rule::enum(PhaseStatus::class)],
            'start_date' => ['nullable', 'date'], 'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
    }

    private function taskData(Request $request, Project $project): array
    {
        $data = $request->validate([
            'title' => ['required', 'max:200'], 'description' => ['nullable', 'max:2000'],
            'phase_id' => ['nullable', Rule::exists('project_phases', 'id')->where('project_id', $project->id)],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', Rule::enum(TaskStatus::class)], 'priority' => ['required', Rule::enum(TaskPriority::class)],
            'due_date' => ['nullable', 'date'],
        ]);
        $data['visible_to_client'] = $request->boolean('visible_to_client');

        return $data;
    }

    private function back(Project $project, string $tab, ?string $message = null)
    {
        $response = redirect()->to(route('admin.projects.show', $project).'#'.$tab);

        return $message ? $response->with('success', $message) : $response;
    }
}
