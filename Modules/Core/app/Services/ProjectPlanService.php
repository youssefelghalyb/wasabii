<?php

namespace Modules\Core\Services;

use Modules\Core\Enums\PhaseStatus;
use Modules\Core\Enums\TaskStatus;
use Modules\Core\Models\Project;
use Modules\Core\Models\ProjectPhase;
use Modules\Core\Models\ProjectTask;

/**
 * The "mini project management" layer: phases and tasks that the team plans and
 * the client follows from the portal.
 */
class ProjectPlanService extends Service
{
    public function __construct(private ProjectService $projects) {}

    public function addPhase(Project $project, array $data): ProjectPhase
    {
        $data['position'] = ($project->phases()->max('position') ?? 0) + 1;

        return $project->phases()->create($data);
    }

    public function updatePhase(ProjectPhase $phase, array $data): ProjectPhase
    {
        $phase->update($data);
        $this->projects->refreshProgress($phase->project);

        return $phase;
    }

    public function deletePhase(ProjectPhase $phase): void
    {
        $project = $phase->project;
        $phase->delete();
        $this->projects->refreshProgress($project);
    }

    public function movePhase(ProjectPhase $phase, string $direction): void
    {
        $siblings = $phase->project->phases()->get()->values();
        $index = $siblings->search(fn ($p) => $p->id === $phase->id);
        $swap = $direction === 'up' ? $index - 1 : $index + 1;

        if ($swap < 0 || $swap >= $siblings->count()) {
            return;
        }

        $other = $siblings[$swap];
        [$a, $b] = [$phase->position, $other->position];
        $phase->update(['position' => $b]);
        $other->update(['position' => $a === $b ? $a + 1 : $a]);
    }

    public function addTask(Project $project, array $data): ProjectTask
    {
        $data['position'] = ($project->tasks()->max('position') ?? 0) + 1;
        $task = $project->tasks()->create($data);
        $this->projects->refreshProgress($project);

        return $task;
    }

    public function updateTask(ProjectTask $task, array $data): ProjectTask
    {
        $task->fill($data);
        $this->stampCompletion($task);
        $task->save();
        $this->afterTaskChange($task);

        return $task;
    }

    public function setTaskStatus(ProjectTask $task, TaskStatus $status): ProjectTask
    {
        return $this->updateTask($task, ['status' => $status]);
    }

    public function deleteTask(ProjectTask $task): void
    {
        $project = $task->project;
        $phase = $task->phase;
        $task->delete();
        $phase && $this->syncPhaseStatus($phase);
        $this->projects->refreshProgress($project);
    }

    private function stampCompletion(ProjectTask $task): void
    {
        $task->completed_at = $task->status === TaskStatus::Done ? ($task->completed_at ?? now()) : null;
    }

    private function afterTaskChange(ProjectTask $task): void
    {
        if ($task->phase) {
            $this->syncPhaseStatus($task->phase);
        }

        $this->projects->refreshProgress($task->project);
    }

    /** A phase follows its tasks: all done → completed, any started → in progress. */
    private function syncPhaseStatus(ProjectPhase $phase): void
    {
        $tasks = $phase->tasks()->get();

        if ($tasks->isEmpty()) {
            return;
        }

        $status = match (true) {
            $tasks->every(fn ($t) => $t->status === TaskStatus::Done) => PhaseStatus::Completed,
            $tasks->contains(fn ($t) => $t->status !== TaskStatus::Todo) => PhaseStatus::InProgress,
            default => $phase->status === PhaseStatus::Completed ? PhaseStatus::InProgress : $phase->status,
        };

        $phase->update(['status' => $status]);
    }
}
