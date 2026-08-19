<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user =
            $request->user();

        /*
        |--------------------------------------------------------------------------
        | UTILISATEUR NON RÉSOLU
        |--------------------------------------------------------------------------
        |
        | Normalement auth/auth:sanctum doit déjà avoir traité ce cas.
        |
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
        | COMPTE ACTIF
        |--------------------------------------------------------------------------
        */

        if ($user->is_active) {
            return $next(
                $request
            );
        }

        /*
        |--------------------------------------------------------------------------
        | API / SANCTUM
        |--------------------------------------------------------------------------
        |
        | Si la requête utilise un Personal Access Token,
        | révoquer le token actuellement utilisé.
        |
        */

        if (
            $request->is('api/*')
            ||
            $request->expectsJson()
        ) {
            $token =
                $user->currentAccessToken();

            if (
                $token
                &&
                method_exists(
                    $token,
                    'delete'
                )
            ) {
                $token->delete();
            }

            return response()->json([
                'success' => false,
                'message' =>
                    'Votre compte est désactivé. Contactez l’administration.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | SESSION WEB
        |--------------------------------------------------------------------------
        |
        | Un compte désactivé ne doit pas conserver
        | une session navigateur valide.
        |
        */

        Auth::guard('web')
            ->logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' =>
                    'Votre compte a été désactivé. Contactez l’administration.',
            ]);
    }
}