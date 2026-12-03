<?php

namespace Modules\Core\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Enums\ChangeRequestStatus;
use Modules\Core\Enums\ChangeRequestType;
use Modules\Core\Enums\TaskPriority;

class ChangeRequest extends Model
{
    protected $fillable = [
        'project_id', 'user_id', 'title', 'description', 'type', 'priority', 'status',
        'admin_response', 'estimated_cost', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ChangeRequestType::class,
            'priority' => TaskPriority::class,
            'status' => ChangeRequestStatus::class,
            'estimated_cost' => 'decimal:2',
            'responded_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
