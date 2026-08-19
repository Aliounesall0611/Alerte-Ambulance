<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {
        $user =
            $request->user();

        /*
        |--------------------------------------------------------------------------
        | AUTHENTIFICATION
        |--------------------------------------------------------------------------
        */

        if (!$user) {
            if (
                $request->expectsJson()
                ||
                $request->is('api/*')
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié.',
                ], 401);
            }

            return redirect()
                ->route('login');
        }

        /*
        |--------------------------------------------------------------------------
        | NORMALISATION DES RÔLES AUTORISÉS
        |--------------------------------------------------------------------------
        */

        $normalizedRoles = [];

        foreach ($roles as $role) {
            $splitRoles =
                preg_split(
                    '/\s*[,|]\s*/',
                    (string) $role,
                    -1,
                    PREG_SPLIT_NO_EMPTY
                );

            foreach ($splitRoles as $normalizedRole) {
                $normalizedRole =
                    strtolower(
                        trim(
                            $normalizedRole
                        )
                    );

                if ($normalizedRole !== '') {
                    $normalizedRoles[] =
                        $normalizedRole;
                }
            }
        }

        $normalizedRoles =
            array_values(
                array_unique(
                    $normalizedRoles
                )
            );

        /*
        |--------------------------------------------------------------------------
        | RÔLE UTILISATEUR
        |--------------------------------------------------------------------------
        */

        $userRole =
            strtolower(
                trim(
                    (string) $user->role
                )
            );

        if (
            in_array(
                $userRole,
                $normalizedRoles,
                true
            )
        ) {
            return $next(
                $request
            );
        }

        /*
        |--------------------------------------------------------------------------
        | REFUS
        |--------------------------------------------------------------------------
        */

        if (
            $request->expectsJson()
            ||
            $request->is('api/*')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.',
            ], 403);
        }

        abort(
            403,
            'Accès non autorisé'
        );
    }
}