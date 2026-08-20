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
use App\Http\Controllers\TriageController;
use App\Http\Controllers\FirstAidController;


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
)
    ->middleware('throttle:5,1')
    ->name('register.submit');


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
        )
            ->middleware('throttle:password-reset')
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
)
    ->middleware(
        'throttle:10,1'
    )
    ->name(
        'password.update'
    );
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
    'active.user',
    'no.cache',
])->group(function () {

    Route::prefix('premiers-secours')
        ->name('first-aid.')
        ->middleware('role:etudiant')
        ->group(function () {
            Route::get('/', [FirstAidController::class, 'index'])->name('index');
            Route::post('/sessions', [FirstAidController::class, 'store'])
                ->middleware('throttle:10,1')
                ->name('store');
            Route::get('/sessions/{session}', [FirstAidController::class, 'show'])->name('show');
            Route::post('/sessions/{session}/reponses', [FirstAidController::class, 'answer'])
                ->middleware('throttle:30,1')
                ->name('answer');
            Route::post('/sessions/{session}/lier-alerte', [FirstAidController::class, 'linkAlert'])
                ->middleware('throttle:10,1')
                ->name('link-alert');
        });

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


            /*
             * Données spécifiques administrateur.
             */
            Route::get(
                '/data',
                [
                    DashboardController::class,
                    'dashboardData',
                ]
            )
                ->middleware('role:administrateur')
                ->name('.data');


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
    */

    Route::prefix('alertes')
        ->name('alertes.')
        ->group(function () {

            Route::get(
                '/',
                [
                    AlerteController::class,
                    'index',
                ]
            )->name('index');


            /*
             * Étudiant ou administrateur :
             * création d'une alerte.
             */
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
                )->middleware('throttle:alertes')
                ->name('store');


                /*
                 * Annulation directe de l'alerte.
                 *
                 * Le contrôleur doit toujours vérifier
                 * que l'étudiant a le droit d'annuler
                 * cette alerte précise.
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
            });


            /*
             * Historique.
             *
             * Le contrôleur reste responsable
             * du filtrage métier selon le rôle.
             */
            Route::get(
                '/historique',
                [
                    AlerteController::class,
                    'historique',
                ]
            )->name('historique');


            /*
             * Supervision opérationnelle.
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
                )
                ->name('en-cours');


            /*
            |--------------------------------------------------------------------------
            | RÉÉVALUATION DU TRIAGE
            |--------------------------------------------------------------------------
            |
            | Réévaluation humaine des observations,
            | avec priorité toujours recalculée automatiquement.
            |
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
                ->whereNumber('alerte')
                ->name('triage.reevaluer');


            /*
             * Consultation.
             *
             * AlerteController doit vérifier :
             *
             * - administrateur ;
             * - demandeur ;
             * - victime ;
             * - ambulancier affecté.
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
    */

    Route::prefix('interventions')
        ->name('interventions.')
        ->group(function () {

            /*
             * Consultation :
             *
             * - administrateur ;
             * - ambulancier.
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
                )
                ->name('index');


            /*
             * Actions opérationnelles :
             *
             * uniquement l'ambulancier.
             *
             * InterventionService vérifie ensuite
             * qu'il s'agit bien de l'ambulancier
             * affecté à cette intervention.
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
        });


    /*
    |--------------------------------------------------------------------------
    | AMBULANCES
    |--------------------------------------------------------------------------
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
    */

    Route::prefix('ambulanciers')
        ->name('ambulanciers.')
        ->group(function () {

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
             * Administrateur ou propriétaire.
             *
             * Le contrôleur conserve la vérification
             * du propriétaire.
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
    */

    Route::prefix('etudiants')
        ->name('etudiants.')
        ->group(function () {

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
             * Administrateur ou étudiant propriétaire.
             *
             * Le contrôleur vérifie le propriétaire.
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
)
    ->middleware(
        'throttle:5,1'
    )
    ->name(
        'profile.password'
    );
        });


    /*
    |--------------------------------------------------------------------------
    | NOTIFICATIONS
    |--------------------------------------------------------------------------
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


    /*
    |--------------------------------------------------------------------------
    | AFFECTATIONS DE SERVICE / GARDES
    |--------------------------------------------------------------------------
    */

    Route::prefix('affectations-service')
        ->name('affectations-service.')
        ->middleware(
            'role:administrateur'
        )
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

    Route::prefix('maintenances')
        ->name('maintenances.')
        ->middleware(
            'role:administrateur'
        )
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

    Route::prefix('equipements')
        ->name('equipements.')
        ->middleware(
            'role:administrateur'
        )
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

    Route::prefix('audit')
        ->name('audit.')
        ->middleware(
            'role:administrateur'
        )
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
