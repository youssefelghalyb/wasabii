<?php

namespace Modules\Core\Traits;

use Modules\Core\Enums\UserRole;

/**
 * Role helpers for the User model.
 */
trait HasRole
{
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isStaff(): bool
    {
        return $this->role?->isStaff() ?? false;
    }

    public function isClient(): bool
    {
        return $this->role === UserRole::Client;
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        foreach ($roles as $role) {
            $role = $role instanceof UserRole ? $role : UserRole::from($role);
            if ($this->role === $role) {
                return true;
            }
        }

        return false;
    }

    public function scopeStaff($query)
    {
        return $query->whereIn('role', [UserRole::Admin->value, UserRole::Team->value]);
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }
}
