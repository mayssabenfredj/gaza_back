<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Usage: ->middleware('role:super-admin') or 'role:admin,editor'
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (empty($roles)) {
            return $next($request);
        }

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $hasRole = $user->roles()->whereIn('name', $roles)->exists();

        if ($hasRole) {
            return $next($request);
        }

        return response()->json([
            'message' => 'You do not have the required role.',
            'required_roles' => $roles,
        ], 403);
    }
}
