<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffRole
{
    /**
     * Admin may access any staff area; others must match one of the allowed roles.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roleList): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('home');
        }

        if ($user->role === 'admin') {
            return $next($request);
        }

        // Use "|" between roles in routes: Laravel splits middleware parameters on commas only.
        $roles = array_map('trim', explode('|', $roleList));

        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        abort(403, 'You are not allowed to access this area.');
    }
}
