<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    /**
     * Usage: ->middleware('permission:campaigns.create')
     * Multiple (OR): ->middleware('permission:campaigns.create,campaigns.update')
     */
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (empty($permissions) || $user->hasAnyPermission($permissions)) {
            return $next($request);
        }

        return response()->json([
            'message' => 'You do not have permission to perform this action.',
            'required_permissions' => $permissions,
        ], 403);
    }
}
