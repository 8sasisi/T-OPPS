<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        if (! in_array($userRole, $roles, true)) {
            // Redirect to user's own dashboard instead of showing 403
            return $this->redirectToUserDashboard($userRole);
        }

        return $next($request);
    }

    /**
     * Redirect the user to their appropriate dashboard based on role.
     */
    protected function redirectToUserDashboard(string $role): RedirectResponse
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'receptionist', 'staff' => redirect()->route('receptionist.dashboard'),
            'patient' => redirect()->route('patient.dashboard'),
            default => redirect()->route('landing'),
        };
    }
}
