<?php

namespace Modules\Core\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Modules\Core\Enums\PhaseStatus;
use Modules\Core\Enums\ProjectStatus;
use Modules\Core\Enums\TaskStatus;
use Modules\Core\Mail\ProjectCreatedMail;
use Modules\Core\Mail\ProjectUpdateMail;
use Modules\Core\Models\Project;
use Modules\Core\Models\ProjectUpdate;

class ProjectService extends Service
{
    public function __construct(private NotificationRecipients $recipients) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, bool $useTemplate = true, bool $notifyClient = true): Project
    {
        $project = $this->transaction(function () use ($data, $useTemplate) {
            $project = Project::create($data);

            if ($useTemplate) {
                $this->applyTemplate($project);
            }

            $project->logActivity("Project {$project->title} was created");

            return $project;
        });

        if ($notifyClient) {
            Mail::to($this->recipients->client($project))->send(new ProjectCreatedMail($project));
        }

        return $project;
    }

    public function update(Project $project, array $data): Project
    {
        $wasCompleted = $project->status === ProjectStatus::Completed;
        $project->fill($data);

        if ($project->status === ProjectStatus::Completed && ! $wasCompleted) {
            $project->completed_at = now();
            $project->progress = 100;
        } elseif ($project->status !== ProjectStatus::Completed) {
            $project->completed_at = null;
        }

        $project->save();
        $project->logActivity("Project updated ({$project->status->label()})");

        return $project;
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }

    /** Seed the phase plan for a project from the configured template for its type. */
    public function applyTemplate(Project $project): void
    {
        $key = $project->type->value === 'studio' ? 'studio' : 'software';

        foreach (config("core.phase_templates.$key") as $i => [$title, $description]) {
            $project->phases()->create([
                'title' => $title,
                'description' => $description,
                'position' => $i + 1,
                'status' => $i === 0 ? PhaseStatus::InProgress : PhaseStatus::Pending,
            ]);
        }
    }

    /** Recalculate progress from task completion (falls back to phase completion). */
    public function refreshProgress(Project $project): int
    {
        $project->unsetRelation('tasks')->unsetRelation('phases');
        $tasks = $project->tasks()->get();

        if ($tasks->isNotEmpty()) {
            $progress = (int) round($tasks->where('status', TaskStatus::Done)->count() / $tasks->count() * 100);
        } else {
            $phases = $project->phases()->get();
            $progress = $phases->isEmpty() ? 0
                : (int) round($phases->where('status', PhaseStatus::Completed)->count() / $phases->count() * 100);
        }

        if ($project->status === ProjectStatus::Completed) {
            $progress = 100;
        }

        $project->forceFill(['progress' => $progress])->save();

        return $progress;
    }

    public function postUpdate(Project $project, User $author, array $data): ProjectUpdate
    {
        $update = $project->updates()->create([
            'user_id' => $author->id,
            'title' => $data['title'],
            'body' => $data['body'] ?? null,
            'notify_client' => (bool) ($data['notify_client'] ?? false),
        ]);

        if ($update->notify_client) {
            Mail::to($this->recipients->client($project))->send(new ProjectUpdateMail($project, $update));
        }

        return $update;
    }
}
