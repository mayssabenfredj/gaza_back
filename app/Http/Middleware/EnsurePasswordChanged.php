<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Block authenticated users with a pending password change from doing
     * anything other than reading their profile, changing the password,
     * or signing out.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && (bool) $user->must_change_password) {
            $allowed = [
                'v1/auth/me',
                'v1/auth/change-password',
                'v1/auth/logout',
            ];

            $path = trim($request->path(), '/');

            if (!in_array($path, $allowed, true)) {
                return response()->json([
                    'message' => 'Password change required.',
                    'code' => 'password_change_required',
                ], 403);
            }
        }

        return $next($request);
    }
}
