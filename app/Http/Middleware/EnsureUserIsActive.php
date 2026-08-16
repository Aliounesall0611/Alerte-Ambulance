<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user =
            $request->user();

        if (
            !$user
            ||
            !$user->is_active
        ) {
            /*
             * Si un token Sanctum existe encore,
             * on le révoque lorsque cela est possible.
             */
            $token =
                $user
                    ?->currentAccessToken();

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
                'success' =>
                    false,

                'message' =>
                    'Votre compte est désactivé. Contactez l’administration.',
            ], 403);
        }

        return $next(
            $request
        );
    }
}