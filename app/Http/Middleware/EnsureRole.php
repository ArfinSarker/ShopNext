<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, $roles, true)) {
            // Hide admin-only routes from non-admin users with 404
            if (count($roles) === 1 && $roles[0] === 'admin') {
                abort(404);
            }
            abort(403, 'Unauthorized access.');
        }

        if ($user->isSeller() && (!$user->is_approved || $user->status !== 'active')) {
            abort(403, 'Your seller account is not approved or active.');
        }

        return $next($request);
    }
}
