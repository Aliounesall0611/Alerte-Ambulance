<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        $userRole = strtolower(trim($request->user()->role ?? ''));

        $normalizedRoles = [];
        foreach ($roles as $role) {
            $splitRoles = preg_split('/\s*[\,\|]\s*/', $role, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($splitRoles as $normalizedRole) {
                $normalizedRoles[] = strtolower(trim($normalizedRole));
            }
        }

        foreach ($normalizedRoles as $role) {
            if ($userRole === $role) {
                return $next($request);
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        abort(403, 'Accès non autorisé');
    }
}
