<?php
// app/Http/Middleware/RoleMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;


class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $user = auth()->user();

        // User must be authenticated AND have one of the required roles
        if (!$user || !in_array($user->role, $roles)) {
            return response()->json([
                'error' => 'Forbidden — you do not have permission to access this resource',
            ], 403);
        }

        return $next($request);
    }
}