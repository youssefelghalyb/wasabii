<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Core\Enums\PhaseStatus;
use Modules\Core\Enums\TaskStatus;

class ProjectPhase extends Model
{
    protected $fillable = ['project_id', 'title', 'description', 'status', 'start_date', 'end_date', 'position'];

    protected function casts(): array
    {
        return ['status' => PhaseStatus::class, 'start_date' => 'date', 'end_date' => 'date'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'phase_id')->orderBy('position');
    }

    public function progress(): int
    {
        $total = $this->tasks->count();

        return $total ? (int) round($this->tasks->where('status', TaskStatus::Done)->count() / $total * 100)
            : ($this->status === PhaseStatus::Completed ? 100 : 0);
    }
}
