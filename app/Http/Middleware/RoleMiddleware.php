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
    public function handle($request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect()->route('landing');
        }

        if (auth()->user()->role !== $role) {
            // Redirect to user's own dashboard instead of showing 403
            return $this->redirectToUserDashboard(auth()->user()->role);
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
            'staff' => redirect()->route('staff.dashboard'),
            'patient' => redirect()->route('patient.dashboard'),
            default => redirect()->route('landing'),
        };
    }
}