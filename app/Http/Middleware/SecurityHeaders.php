<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        /*
         * Générer entièrement la réponse
         * avant d'ajouter les headers.
         */
        $response =
            $next(
                $request
            );

        /*
        |--------------------------------------------------------------------------
        | MIME SNIFFING
        |--------------------------------------------------------------------------
        */

        $response
            ->headers
            ->set(
                'X-Content-Type-Options',
                'nosniff'
            );

        /*
        |--------------------------------------------------------------------------
        | CLICKJACKING
        |--------------------------------------------------------------------------
        */

        $response
            ->headers
            ->set(
                'X-Frame-Options',
                'DENY'
            );

        /*
        |--------------------------------------------------------------------------
        | REFERRER POLICY
        |--------------------------------------------------------------------------
        */

        $response
            ->headers
            ->set(
                'Referrer-Policy',
                'strict-origin-when-cross-origin'
            );

        /*
        |--------------------------------------------------------------------------
        | PERMISSIONS POLICY
        |--------------------------------------------------------------------------
        |
        | La géolocalisation est nécessaire
        | à l'application.
        |
        | Caméra et microphone sont interdits.
        |
        */

        $response
            ->headers
            ->set(
                'Permissions-Policy',
                'geolocation=(self), camera=(), microphone=()'
            );

        /*
        |--------------------------------------------------------------------------
        | CONTENT SECURITY POLICY — SOCLE SÛR
        |--------------------------------------------------------------------------
        |
        | IMPORTANT :
        |
        | On ne définit volontairement PAS encore :
        |
        | - default-src
        | - script-src
        | - style-src
        | - connect-src
        |
        | car l'application utilise actuellement :
        |
        | - scripts Blade inline ;
        | - Pusher ;
        | - Leaflet ;
        | - CDN externes ;
        | - polices externes.
        |
        | Une politique stricte sur ces directives nécessiterait
        | des nonces / hashes et une migration des scripts.
        |
        | Ce socle apporte néanmoins plusieurs protections
        | sans casser le frontend actuel.
        |
        */

        $response
            ->headers
            ->set(
                'Content-Security-Policy',
                implode(
                    '; ',
                    [
                        "base-uri 'self'",
                        "object-src 'none'",
                        "frame-ancestors 'none'",
                        "form-action 'self'",
                    ]
                )
            );

        /*
        |--------------------------------------------------------------------------
        | HSTS
        |--------------------------------------------------------------------------
        |
        | Uniquement :
        |
        | - en production ;
        | - pour une requête reconnue HTTPS.
        |
        | Render termine TLS devant Laravel.
        | TrustProxies permet à Laravel de reconnaître
        | X-Forwarded-Proto=https.
        |
        | Pas de includeSubDomains volontairement.
        |
        */

        if (
            app()->environment(
                'production'
            )
            &&
            $request->isSecure()
        ) {
            $response
                ->headers
                ->set(
                    'Strict-Transport-Security',
                    'max-age=31536000'
                );
        }

        return $response;
    }
}