<?php

namespace Modules\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Core\Enums\ProjectStatus;
use Modules\Core\Enums\ServiceType;
use Modules\Core\Traits\BelongsToClient;
use Modules\Core\Traits\HasSlug;
use Modules\Core\Traits\LogsActivity;

class Project extends Model
{
    use BelongsToClient, HasSlug, LogsActivity, SoftDeletes;

    protected $fillable = [
        'client_id', 'manager_id', 'title', 'slug', 'type', 'status', 'description', 'budget',
        'start_date', 'due_date', 'completed_at', 'progress',
    ];

    protected function casts(): array
    {
        return [
            'type' => ServiceType::class,
            'status' => ProjectStatus::class,
            'budget' => 'decimal:2',
            'start_date' => 'date',
            'due_date' => 'date',
            'completed_at' => 'date',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function phases(): HasMany
    {
        return $this->hasMany(ProjectPhase::class)->orderBy('position');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class)->orderBy('position');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectUpdate::class)->latest();
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(ChangeRequest::class)->latest();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function isOverdue(): bool
    {
        return $this->status->isOpen() && $this->due_date && $this->due_date->isPast();
    }
}
