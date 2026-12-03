<?php

namespace Modules\Core\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Core\Models\Activity;

/**
 * Lets a model record a human readable activity trail (shown on dashboards).
 */
trait LogsActivity
{
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')->latest();
    }

    public function logActivity(string $description, ?int $userId = null, array $properties = []): Activity
    {
        return $this->activities()->create([
            'user_id' => $userId ?? auth()->id(),
            'description' => $description,
            'properties' => $properties ?: null,
        ]);
    }
}
