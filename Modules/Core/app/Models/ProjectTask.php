<?php

namespace Modules\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Enums\TaskPriority;
use Modules\Core\Enums\TaskStatus;

class ProjectTask extends Model
{
    protected $fillable = [
        'project_id', 'phase_id', 'assignee_id', 'title', 'description', 'status', 'priority',
        'due_date', 'visible_to_client', 'position', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'priority' => TaskPriority::class,
            'due_date' => 'date',
            'visible_to_client' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function phase(): BelongsTo
    {
        return $this->belongsTo(ProjectPhase::class, 'phase_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function isOverdue(): bool
    {
        return $this->status !== TaskStatus::Done && $this->due_date && $this->due_date->isPast();
    }
}
