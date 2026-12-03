<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage: ->middleware('role:staff') | 'role:admin' | 'role:client'
 * Inactive accounts are signed out.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $scope): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['email' => 'This account has been deactivated. Please contact us.']);
        }

        $allowed = match ($scope) {
            'staff' => $user->isStaff(),
            'admin' => $user->isAdmin(),
            'client' => $user->isClient() && $user->client_id,
            default => false,
        };

        abort_unless($allowed, 403, 'You do not have access to this area.');

        return $next($request);
    }
}
