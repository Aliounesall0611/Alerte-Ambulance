<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\TriageController;


/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION PUBLIQUE
|--------------------------------------------------------------------------
|
| Une inscription publique crée exclusivement un compte étudiant.
|
*/

Route::post(
    '/register',
    [
        AuthController::class,
        'register',
    ]
)
    ->middleware('throttle:5,1');


Route::post(
    '/login',
    [
        AuthController::class,
        'login',
    ]
)
    ->middleware('throttle:10,1');


/*
|--------------------------------------------------------------------------
| ROUTES AUTHENTIFIÉES SANCTUM
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    'active.user',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTHENTIFICATION / SESSION API
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/logout',
        [
            AuthController::class,
            'logout',
        ]
    );


    Route::get(
        '/me',
        [
            AuthController::class,
            'me',
        ]
    );


    Route::get(
        '/verify-token',
        [
            AuthController::class,
            'verifyToken',
        ]
    );


    /*
    |--------------------------------------------------------------------------
    | ALERTES
    |--------------------------------------------------------------------------
    */

    Route::prefix('alertes')
        ->group(function () {

            /*
             * Consultation.
             *
             * AlerteController doit continuer à filtrer selon :
             *
             * - administrateur ;
             * - étudiant demandeur / victime ;
             * - ambulancier affecté.
             */
            Route::get(
                '/',
                [
                    AlerteController::class,
                    'index',
                ]
            );


            Route::get(
                '/historique',
                [
                    AlerteController::class,
                    'historique',
                ]
            );


            /*
             * Alertes opérationnelles :
             * administrateur / ambulancier.
             */
            Route::get(
                '/en-cours',
                [
                    AlerteController::class,
                    'enCours',
                ]
            )
                ->middleware(
                    'role:ambulancier,administrateur'
                );


            /*
             * Création :
             * étudiant ou administrateur.
             */
            Route::post(
                '/',
                [
                    AlerteController::class,
                    'store',
                ]
            )
                ->middleware(
                    'role:etudiant,administrateur',
                    'throttle:alertes',
                );


            /*
             * Réévaluation du triage :
             * administrateur uniquement.
             */
            Route::post(
                '/{alerte}/triage/reevaluer',
                [
                    TriageController::class,
                    'reevaluer',
                ]
            )
                ->middleware(
                    'role:administrateur'
                )
                ->whereNumber('alerte');


            /*
             * Consultation d'une alerte.
             *
             * La vérification métier reste dans
             * AlerteController.
             */
            Route::get(
                '/{id}',
                [
                    AlerteController::class,
                    'show',
                ]
            )
                ->whereNumber('id');


            /*
             * IMPORTANT :
             *
             * L'ancienne route :
             *
             * PUT /alertes/{id}/statut
             *
             * est volontairement supprimée.
             *
             * Les transitions opérationnelles V2
             * passent désormais par InterventionController.
             */
        });


    /*
    |--------------------------------------------------------------------------
    | INTERVENTIONS V2
    |--------------------------------------------------------------------------
    */

    Route::prefix('interventions')
        ->group(function () {

            /*
             * Consultation :
             * ambulancier + administrateur.
             */
            Route::get(
                '/',
                [
                    InterventionController::class,
                    'index',
                ]
            )
                ->middleware(
                    'role:ambulancier,administrateur'
                );


            /*
             * Actions terrain :
             * ambulancier uniquement.
             *
             * InterventionService doit ensuite
             * vérifier que l'intervention appartient
             * réellement à cet ambulancier.
             */
            Route::middleware(
                'role:ambulancier'
            )->group(function () {

                Route::post(
                    '/{intervention}/accepter',
                    [
                        InterventionController::class,
                        'accepter',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/refuser',
                    [
                        InterventionController::class,
                        'refuser',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/demarrer',
                    [
                        InterventionController::class,
                        'demarrer',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/arriver',
                    [
                        InterventionController::class,
                        'arriverSurPlace',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/prise-en-charge',
                    [
                        InterventionController::class,
                        'prendreEnCharge',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/transport',
                    [
                        InterventionController::class,
                        'commencerTransport',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/terminer',
                    [
                        InterventionController::class,
                        'terminer',
                    ]
                )
                    ->whereNumber('intervention');


                Route::post(
                    '/{intervention}/annuler',
                    [
                        InterventionController::class,
                        'annuler',
                    ]
                )
                    ->whereNumber('intervention');
            });
        });


    /*
    |--------------------------------------------------------------------------
    | ÉTUDIANTS
    |--------------------------------------------------------------------------
    */

    Route::prefix('etudiants')
        ->group(function () {

            /*
             * Administration uniquement.
             */
            Route::middleware(
                'role:administrateur'
            )->group(function () {

                Route::get(
                    '/',
                    [
                        EtudiantController::class,
                        'index',
                    ]
                );


                Route::post(
                    '/',
                    [
                        EtudiantController::class,
                        'store',
                    ]
                );


                Route::get(
                    '/statistiques',
                    [
                        EtudiantController::class,
                        'statistiques',
                    ]
                );


                Route::delete(
                    '/{id}',
                    [
                        EtudiantController::class,
                        'destroy',
                    ]
                )
                    ->whereNumber('id');
            });


            /*
             * Administrateur ou étudiant propriétaire.
             *
             * EtudiantController doit conserver
             * la vérification du propriétaire.
             */
            Route::get(
                '/{id}',
                [
                    EtudiantController::class,
                    'show',
                ]
            )
                ->whereNumber('id');


            Route::put(
                '/{id}',
                [
                    EtudiantController::class,
                    'update',
                ]
            )
                ->whereNumber('id');
        });


    /*
    |--------------------------------------------------------------------------
    | AMBULANCES
    |--------------------------------------------------------------------------
    */

    Route::prefix('ambulances')
        ->group(function () {

            /*
             * Consultation.
             *
             * AmbulanceController doit toujours
             * contrôler la visibilité métier.
             */
            Route::get(
                '/',
                [
                    AmbulanceController::class,
                    'index',
                ]
            );


            Route::get(
                '/disponibles',
                [
                    AmbulanceController::class,
                    'disponibles',
                ]
            )
                ->middleware(
                    'role:ambulancier,administrateur'
                );


            /*
             * Administration.
             */
            Route::middleware(
                'role:administrateur'
            )->group(function () {

                Route::post(
                    '/',
                    [
                        AmbulanceController::class,
                        'store',
                    ]
                );


                Route::get(
                    '/statistiques',
                    [
                        AmbulanceController::class,
                        'statistiques',
                    ]
                );


                Route::put(
                    '/{id}',
                    [
                        AmbulanceController::class,
                        'update',
                    ]
                )
                    ->whereNumber('id');


                Route::delete(
                    '/{id}',
                    [
                        AmbulanceController::class,
                        'destroy',
                    ]
                )
                    ->whereNumber('id');
            });


            /*
             * Consultation individuelle.
             */
            Route::get(
                '/{id}',
                [
                    AmbulanceController::class,
                    'show',
                ]
            )
                ->whereNumber('id');


            /*
             * IMPORTANT :
             *
             * PUT /ambulances/{id}/statut
             *
             * est volontairement supprimée.
             *
             * Une ambulance ne doit plus pouvoir
             * être arbitrairement basculée pendant
             * un workflow V2.
             */
        });


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::prefix('dashboard')
        ->group(function () {

            /*
             * Les contrôleurs peuvent renvoyer des données
             * adaptées au rôle pour les deux premières routes.
             */
            Route::get(
                '/stats',
                [
                    DashboardController::class,
                    'stats',
                ]
            );


            Route::get(
                '/activite-recente',
                [
                    DashboardController::class,
                    'activiteRecente',
                ]
            );


            Route::get(
                '/graphiques',
                [
                    DashboardController::class,
                    'graphiques',
                ]
            );
        });
});