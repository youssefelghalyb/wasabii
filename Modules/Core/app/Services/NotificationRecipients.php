<?php

namespace Modules\Core\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Modules\Core\Models\Client;
use Modules\Core\Models\Project;

/**
 * Resolves who should receive an email: the studio team or a client's logins.
 */
class NotificationRecipients
{
    /** @return Collection<int, string> */
    public function staff(): Collection
    {
        $configured = collect(config('core.notify_emails'));

        if ($configured->isNotEmpty()) {
            return $configured->values();
        }

        return User::staff()->where('is_active', true)->pluck('email');
    }

    /** @return Collection<int, string> */
    public function client(Client|Project $subject): Collection
    {
        $client = $subject instanceof Project ? $subject->client : $subject;

        return $client->users()->where('is_active', true)->pluck('email')
            ->whenEmpty(fn () => collect([$client->email]))->unique()->values();
    }
}
