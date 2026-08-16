<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\AmbulancierController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\AffectationServiceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\AuditLogController;


/*
|--------------------------------------------------------------------------
| PAGE D'ACCUEIL
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [
        HomeController::class,
        'index',
    ]
)->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTIFICATION - INVITÉS
|--------------------------------------------------------------------------
*/

Route::middleware('guest')
    ->group(function () {

        Route::get(
            '/login',
            [
                AuthController::class,
                'showLogin',
            ]
        )->name('login');

        Route::post(
            '/login',
            [
                AuthController::class,
                'login',
            ]
        )->name('login.submit');


        Route::get(
            '/register',
            [
                AuthController::class,
                'showRegister',
            ]
        )->name('register');

        Route::post(
            '/register',
            [
                AuthController::class,
                'register',
            ]
        )->name('register.submit');

         /*
    |--------------------------------------------------------------------------
    | MOT DE PASSE OUBLIÉ
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/forgot-password',
        [
            PasswordResetController::class,
            'showForgotPassword',
        ]
    )->name('password.request');


    Route::post(
        '/forgot-password',
        [
            PasswordResetController::class,
            'sendResetLink',
        ]
    )->middleware('throttle:password-reset')
    ->name('password.email');


    /*
    |--------------------------------------------------------------------------
    | RÉINITIALISATION DU MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/reset-password/{token}',
        [
            PasswordResetController::class,
            'showResetPassword',
        ]
    )->name('password.reset');


    Route::post(
        '/reset-password',
        [
            PasswordResetController::class,
            'resetPassword',
        ]
    )->name('password.update');
    });


/*
|--------------------------------------------------------------------------
| DÉCONNEXION
|--------------------------------------------------------------------------
*/

Route::post(
    '/logout',
    [
        AuthController::class,
        'logout',
    ]
)
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ROUTES AUTHENTIFIÉES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'no.cache',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::prefix('dashboard')
        ->name('dashboard')
        ->group(function () {

            Route::get(
                '/',
                [
                    DashboardController::class,
                    'index',
                ]
            );

            Route::get(
                '/stats',
                [
                    DashboardController::class,
                    'stats',
                ]
            )->name('.stats');

            Route::get(
                '/graphiques',
                [
                    DashboardController::class,
                    'graphiques',
                ]
            )->name('.graphiques');

            Route::get(
                '/data',
                [
                    DashboardController::class,
                    'dashboardData',
                ]
            )->name('.data');

            Route::get(
                '/activite-recente',
                [
                    DashboardController::class,
                    'activiteRecente',
                ]
            )->name('.activite-recente');
        });


    /*
    |--------------------------------------------------------------------------
    | ALERTES
    |--------------------------------------------------------------------------
    |
    | V2 :
    |
    | Les changements de statut opérationnels d'une ambulance ne passent
    | plus par :
    |
    |   alertes/{id}/accept
    |   alertes/{id}/start
    |   alertes/{id}/arrive
    |   alertes/{id}/complete
    |
    | Ils passent désormais exclusivement par InterventionController.
    |
    */

    Route::prefix('alertes')
        ->name('alertes.')
        ->group(function () {

            /*
             * IMPORTANT :
             * les routes statiques restent avant /{id}.
             */

            Route::get(
                '/',
                [
                    AlerteController::class,
                    'index',
                ]
            )->name('index');


            Route::middleware(
                'role:etudiant,administrateur'
            )->group(function () {

                Route::get(
                    '/creer',
                    [
                        AlerteController::class,
                        'create',
                    ]
                )->name('create');

                Route::post(
                    '/',
                    [
                        AlerteController::class,
                        'store',
                    ]
                )->name('store');
            });


            Route::get(
                '/historique',
                [
                    AlerteController::class,
                    'historique',
                ]
            )->name('historique');


            Route::get(
                '/en-cours',
                [
                    AlerteController::class,
                    'enCours',
                ]
            )
                ->middleware(
                    'role:ambulancier,administrateur'
                )
                ->name('en-cours');


            /*
|--------------------------------------------------------------------------
| ANNULER UNE ALERTE
|--------------------------------------------------------------------------
*/

Route::post(
    '/{id}/cancel',
    [
        AlerteController::class,
        'cancel',
    ]
)
    ->whereNumber('id')
    ->name('cancel');

            /*
             * Consultation.
             *
             * AlerteController doit vérifier la visibilité métier :
             * administrateur, demandeur, victime ou ambulancier affecté.
             */

            Route::get(
                '/{id}',
                [
                    AlerteController::class,
                    'show',
                ]
            )
                ->whereNumber('id')
                ->name('show');
        });


    /*
    |--------------------------------------------------------------------------
    | INTERVENTIONS V2
    |--------------------------------------------------------------------------
    |
    | Le workflow opérationnel est maintenant centralisé ici.
    |
    | Affectée
    |   ↓
    | Acceptée / Refusée
    |   ↓
    | En route
    |   ↓
    | Sur place
    |   ↓
    | Prise en charge
    |   ↓
    | Transport
    |   ↓
    | Terminée
    |
    */

    Route::prefix('interventions')
        ->name('interventions.')
        ->middleware(
            'role:ambulancier,administrateur'
        )
        ->group(function () {

            Route::get(
                '/',
                [
                    InterventionController::class,
                    'index',
                ]
            )->name('index');


            Route::post(
                '/{intervention}/accepter',
                [
                    InterventionController::class,
                    'accepter',
                ]
            )
                ->whereNumber('intervention')
                ->name('accepter');


            Route::post(
                '/{intervention}/refuser',
                [
                    InterventionController::class,
                    'refuser',
                ]
            )
                ->whereNumber('intervention')
                ->name('refuser');


            Route::post(
                '/{intervention}/demarrer',
                [
                    InterventionController::class,
                    'demarrer',
                ]
            )
                ->whereNumber('intervention')
                ->name('demarrer');


            Route::post(
                '/{intervention}/arriver',
                [
                    InterventionController::class,
                    'arriverSurPlace',
                ]
            )
                ->whereNumber('intervention')
                ->name('arriver');


            Route::post(
                '/{intervention}/prise-en-charge',
                [
                    InterventionController::class,
                    'prendreEnCharge',
                ]
            )
                ->whereNumber('intervention')
                ->name('prise-en-charge');


            Route::post(
                '/{intervention}/transport',
                [
                    InterventionController::class,
                    'commencerTransport',
                ]
            )
                ->whereNumber('intervention')
                ->name('transport');


            Route::post(
                '/{intervention}/terminer',
                [
                    InterventionController::class,
                    'terminer',
                ]
            )
                ->whereNumber('intervention')
                ->name('terminer');


            Route::post(
                '/{intervention}/annuler',
                [
                    InterventionController::class,
                    'annuler',
                ]
            )
                ->whereNumber('intervention')
                ->name('annuler');
        });


    /*
    |--------------------------------------------------------------------------
    | AMBULANCES
    |--------------------------------------------------------------------------
    |
    | Administrateur :
    |   CRUD complet.
    |
    | Ambulancier :
    |   index/show autorisés par le contrôleur uniquement pour
    |   son ambulance actuellement affectée.
    |
    | Étudiant :
    |   interdit par AmbulanceController.
    |
    */

    Route::prefix('ambulances')
        ->name('ambulances.')
        ->group(function () {

            /*
             * Consultation protégée par AmbulanceController.
             */

            Route::get(
                '/',
                [
                    AmbulanceController::class,
                    'index',
                ]
            )->name('index');


            /*
             * Administration.
             *
             * create reste impérativement avant /{id}.
             */

            Route::middleware(
                'role:administrateur'
            )->group(function () {

                Route::get(
                    '/create',
                    [
                        AmbulanceController::class,
                        'create',
                    ]
                )->name('create');


                Route::post(
                    '/',
                    [
                        AmbulanceController::class,
                        'store',
                    ]
                )->name('store');
            });


            /*
             * Consultation d'une ambulance.
             */

            Route::get(
                '/{id}',
                [
                    AmbulanceController::class,
                    'show',
                ]
            )
                ->whereNumber('id')
                ->name('show');


            /*
             * Modification / suppression administrateur.
             */

            Route::middleware(
                'role:administrateur'
            )->group(function () {

                Route::get(
                    '/{id}/edit',
                    [
                        AmbulanceController::class,
                        'edit',
                    ]
                )
                    ->whereNumber('id')
                    ->name('edit');


                Route::put(
                    '/{id}',
                    [
                        AmbulanceController::class,
                        'update',
                    ]
                )
                    ->whereNumber('id')
                    ->name('update');


                Route::delete(
                    '/{id}',
                    [
                        AmbulanceController::class,
                        'destroy',
                    ]
                )
                    ->whereNumber('id')
                    ->name('destroy');
            });
        });


    /*
    |--------------------------------------------------------------------------
    | AMBULANCIERS
    |--------------------------------------------------------------------------
    |
    | Administrateur :
    |   index/create/store/edit/update/toggle/destroy.
    |
    | show :
    |   administrateur OU ambulancier propriétaire de la fiche.
    |
    | La vérification du propriétaire est faite dans AmbulancierController.
    |
    */

    Route::prefix('ambulanciers')
        ->name('ambulanciers.')
        ->group(function () {

            /*
             * Administration.
             */

            Route::middleware(
                'role:administrateur'
            )->group(function () {

                Route::get(
                    '/',
                    [
                        AmbulancierController::class,
                        'index',
                    ]
                )->name('index');


                Route::get(
                    '/create',
                    [
                        AmbulancierController::class,
                        'create',
                    ]
                )->name('create');


                Route::post(
                    '/',
                    [
                        AmbulancierController::class,
                        'store',
                    ]
                )->name('store');
            });


            /*
             * Accessible à l'administrateur ou
             * à l'ambulancier lui-même.
             */

            Route::get(
                '/{id}',
                [
                    AmbulancierController::class,
                    'show',
                ]
            )
                ->whereNumber('id')
                ->name('show');


            /*
             * Administration uniquement.
             */

            Route::middleware(
                'role:administrateur'
            )->group(function () {

                Route::get(
                    '/{id}/edit',
                    [
                        AmbulancierController::class,
                        'edit',
                    ]
                )
                    ->whereNumber('id')
                    ->name('edit');


                Route::put(
                    '/{id}',
                    [
                        AmbulancierController::class,
                        'update',
                    ]
                )
                    ->whereNumber('id')
                    ->name('update');


                Route::post(
                    '/{id}/toggle',
                    [
                        AmbulancierController::class,
                        'toggleActive',
                    ]
                )
                    ->whereNumber('id')
                    ->name('toggle');


                Route::delete(
                    '/{id}',
                    [
                        AmbulancierController::class,
                        'destroy',
                    ]
                )
                    ->whereNumber('id')
                    ->name('destroy');
            });
        });


    /*
    |--------------------------------------------------------------------------
    | ÉTUDIANTS
    |--------------------------------------------------------------------------
    |
    | Administrateur :
    |   index/create/store/destroy.
    |
    | Administrateur OU étudiant propriétaire :
    |   show/edit/update.
    |
    | EtudiantController contrôle que l'étudiant ne consulte/modifie
    | jamais le profil d'un autre étudiant.
    |
    */

    Route::prefix('etudiants')
        ->name('etudiants.')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | ADMINISTRATION
            |--------------------------------------------------------------------------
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
                )->name('index');


                Route::get(
                    '/create',
                    [
                        EtudiantController::class,
                        'create',
                    ]
                )->name('create');


                Route::post(
                    '/',
                    [
                        EtudiantController::class,
                        'store',
                    ]
                )->name('store');
            });


            /*
            |--------------------------------------------------------------------------
            | PROFIL ÉTUDIANT
            |--------------------------------------------------------------------------
            |
            | Pas de middleware role ici.
            |
            | Le contrôleur autorise :
            |
            |   - administrateur ;
            |   - étudiant propriétaire uniquement.
            |
            */

            Route::get(
                '/{id}',
                [
                    EtudiantController::class,
                    'show',
                ]
            )
                ->whereNumber('id')
                ->name('show');


            Route::get(
                '/{id}/edit',
                [
                    EtudiantController::class,
                    'edit',
                ]
            )
                ->whereNumber('id')
                ->name('edit');


            Route::put(
                '/{id}',
                [
                    EtudiantController::class,
                    'update',
                ]
            )
                ->whereNumber('id')
                ->name('update');


            /*
            |--------------------------------------------------------------------------
            | SUPPRESSION ADMINISTRATEUR
            |--------------------------------------------------------------------------
            */

            Route::delete(
                '/{id}',
                [
                    EtudiantController::class,
                    'destroy',
                ]
            )
                ->middleware(
                    'role:administrateur'
                )
                ->whereNumber('id')
                ->name('destroy');
        });


    /*
    |--------------------------------------------------------------------------
    | PROFIL DE L'UTILISATEUR CONNECTÉ
    |--------------------------------------------------------------------------
    */

    Route::prefix('profil')
        ->group(function () {

            Route::get(
                '/',
                [
                    ProfileController::class,
                    'index',
                ]
            )->name('profile');


            Route::put(
                '/',
                [
                    ProfileController::class,
                    'update',
                ]
            )->name('profile.update');


            Route::post(
                '/photo',
                [
                    ProfileController::class,
                    'updatePhoto',
                ]
            )->name('profile.photo');


            Route::post(
                '/password',
                [
                    ProfileController::class,
                    'changePassword',
                ]
            )->name('profile.password');
        });


    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
    |
    | IMPORTANT :
    |
    | Les routes statiques doivent rester AVANT /{id}.
    |
    | Sinon Laravel peut interpréter :
    |
    |     clear-read
    |     read-all
    |     unread-count
    |
    | comme la valeur du paramètre {id}.
    |
    */

    Route::prefix('notifications')
        ->name('notifications.')
        ->group(function () {

            Route::get(
                '/',
                [
                    NotificationController::class,
                    'index',
                ]
            )->name('index');


            /*
             * Routes statiques.
             */

            Route::delete(
                '/clear-read',
                [
                    NotificationController::class,
                    'clearRead',
                ]
            )->name('clear-read');


            Route::put(
                '/read-all',
                [
                    NotificationController::class,
                    'markAllAsRead',
                ]
            )->name('read-all');


            Route::get(
                '/unread-count',
                [
                    NotificationController::class,
                    'unreadCount',
                ]
            )->name('unread-count');


            /*
             * Routes dynamiques.
             */

            Route::put(
                '/{id}/read',
                [
                    NotificationController::class,
                    'markAsRead',
                ]
            )
                ->whereNumber('id')
                ->name('read');


            Route::delete(
                '/{id}',
                [
                    NotificationController::class,
                    'destroy',
                ]
            )
                ->whereNumber('id')
                ->name('destroy');
        });


    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    Route::prefix('statistiques')
        ->name('statistiques.')
        ->middleware(
            'role:administrateur'
        )
        ->group(function () {

            Route::get(
                '/',
                [
                    StatistiqueController::class,
                    'index',
                ]
            )->name('index');


            Route::get(
                '/chart-data',
                [
                    StatistiqueController::class,
                    'chartData',
                ]
            )->name('chart-data');


            Route::get(
                '/export-pdf',
                [
                    StatistiqueController::class,
                    'exportPDF',
                ]
            )->name('export-pdf');


            Route::get(
                '/export-excel',
                [
                    StatistiqueController::class,
                    'exportExcel',
                ]
            )->name('export-excel');
        });
});

/*
|--------------------------------------------------------------------------
| AFFECTATIONS DE SERVICE / GARDES
|--------------------------------------------------------------------------
|
| Le contrôleur vérifie également que l'utilisateur
| est administrateur.
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'no.cache',
])
    ->prefix('affectations-service')
    ->name('affectations-service.')
    ->group(function () {

        Route::get(
            '/',
            [
                AffectationServiceController::class,
                'index',
            ]
        )->name('index');


        Route::get(
            '/create',
            [
                AffectationServiceController::class,
                'create',
            ]
        )->name('create');


        Route::post(
            '/',
            [
                AffectationServiceController::class,
                'store',
            ]
        )->name('store');


        Route::post(
            '/{affectation}/demarrer',
            [
                AffectationServiceController::class,
                'demarrer',
            ]
        )
            ->whereNumber('affectation')
            ->name('demarrer');


        Route::post(
            '/{affectation}/terminer',
            [
                AffectationServiceController::class,
                'terminer',
            ]
        )
            ->whereNumber('affectation')
            ->name('terminer');


        Route::post(
            '/{affectation}/annuler',
            [
                AffectationServiceController::class,
                'annuler',
            ]
        )
            ->whereNumber('affectation')
            ->name('annuler');
    });


    /*
|--------------------------------------------------------------------------
| MAINTENANCES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'no.cache',
])
    ->prefix('maintenances')
    ->name('maintenances.')
    ->group(function () {

        Route::get(
            '/',
            [
                MaintenanceController::class,
                'index',
            ]
        )->name('index');


        Route::get(
            '/create',
            [
                MaintenanceController::class,
                'create',
            ]
        )->name('create');


        Route::post(
            '/',
            [
                MaintenanceController::class,
                'store',
            ]
        )->name('store');


        Route::post(
            '/{maintenance}/demarrer',
            [
                MaintenanceController::class,
                'demarrer',
            ]
        )
            ->whereNumber('maintenance')
            ->name('demarrer');


        Route::post(
            '/{maintenance}/terminer',
            [
                MaintenanceController::class,
                'terminer',
            ]
        )
            ->whereNumber('maintenance')
            ->name('terminer');


        Route::post(
            '/{maintenance}/annuler',
            [
                MaintenanceController::class,
                'annuler',
            ]
        )
            ->whereNumber('maintenance')
            ->name('annuler');
    });

    /*
|--------------------------------------------------------------------------
| ÉQUIPEMENTS
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'no.cache',
])
    ->prefix('equipements')
    ->name('equipements.')
    ->group(function () {

        Route::get(
            '/',
            [
                EquipementController::class,
                'index',
            ]
        )->name('index');


        Route::get(
            '/create',
            [
                EquipementController::class,
                'create',
            ]
        )->name('create');


        Route::post(
            '/',
            [
                EquipementController::class,
                'store',
            ]
        )->name('store');


        /*
        |--------------------------------------------------------------------------
        | ÉQUIPEMENT D'UNE AMBULANCE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/ambulances/{ambulance}',
            [
                EquipementController::class,
                'ambulance',
            ]
        )
            ->whereNumber('ambulance')
            ->name('ambulance');


        Route::put(
            '/ambulances/{ambulance}',
            [
                EquipementController::class,
                'updateAmbulance',
            ]
        )
            ->whereNumber('ambulance')
            ->name('ambulance.update');


        /*
        |--------------------------------------------------------------------------
        | CATALOGUE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/{equipement}/edit',
            [
                EquipementController::class,
                'edit',
            ]
        )
            ->whereNumber('equipement')
            ->name('edit');


        Route::put(
            '/{equipement}',
            [
                EquipementController::class,
                'update',
            ]
        )
            ->whereNumber('equipement')
            ->name('update');


        Route::post(
            '/{equipement}/toggle',
            [
                EquipementController::class,
                'toggle',
            ]
        )
            ->whereNumber('equipement')
            ->name('toggle');
    });

    /*
|--------------------------------------------------------------------------
| AUDIT & JOURNAL D'ACTIVITÉ
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'no.cache',
])
    ->prefix('audit')
    ->name('audit.')
    ->group(function () {

        Route::get(
            '/',
            [
                AuditLogController::class,
                'index',
            ]
        )->name('index');


        Route::get(
            '/{auditLog}',
            [
                AuditLogController::class,
                'show',
            ]
        )
            ->whereNumber('auditLog')
            ->name('show');
    });


/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return redirect()
        ->route('home');
});