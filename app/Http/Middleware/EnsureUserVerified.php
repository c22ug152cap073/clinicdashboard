<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserVerified
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        // 🔒 If not logged in (extra safety)
        if (!$user) {
            return redirect('/');
        }

        // ❌ If NOT verified → redirect to verify page
        if (!$user->phone_verified || !$user->email_verified_at) {
            return redirect()->route('verify.page');
        }

        // ✅ If verified → allow access
        return $next($request);
    }
}
