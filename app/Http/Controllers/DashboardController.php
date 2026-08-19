<?php

namespace App\Http\Controllers;

use App\Http\Resources\AmbulanceResource;
use App\Models\AffectationService;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PRINCIPAL
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user =
            auth()->user();

        abort_unless(
            $user,
            401
        );

        return match (true) {
            $user->isAdmin() =>
                $this->dashboardAdministrateur(),

            $user->isAmbulancier() =>
                $this->dashboardAmbulancier(
                    $user
                ),

            $user->isEtudiant() =>
                $this->dashboardEtudiant(
                    $user
                ),

            default =>
                abort(
                    403,
                    'Votre rôle ne permet pas d’accéder à ce tableau de bord.'
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | ADMINISTRATEUR
    |--------------------------------------------------------------------------
    */

    protected function dashboardAdministrateur()
    {
        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $stats = Cache::remember(
            'dashboard:admin:kpis:v1',
            now()->addSeconds(5),
            function (): array {
                return [
            'alertes_total' =>
                Alerte::count(),

            'alertes_en_cours' =>
                Alerte::query()
                    ->whereNotIn(
                        'statut_v2',
                        [
                            'cloturee',
                            'annulee',
                        ]
                    )
                    ->count(),

            'alertes_aujourdhui' =>
                Alerte::query()
                    ->whereDate(
                        'date_heure',
                        today()
                    )
                    ->count(),

            'alertes_critiques' =>
                $this
                    ->alertesCritiquesQuery()
                    ->count(),

            'alertes_en_attente_ressource' =>
                $this
                    ->alertesEnAttentePrioriseesQuery()
                    ->count(),

            'alertes_en_dispatch' =>
                Alerte::query()
                    ->where(
                        'statut_v2',
                        'en_dispatch'
                    )
                    ->count(),

            'ambulances_total' =>
                Ambulance::count(),

            'ambulances_disponibles' =>
                $this
                    ->ambulancesDispatchablesQuery()
                    ->count(),

            'ambulances_en_intervention' =>
                Ambulance::query()
                    ->where(
                        'statut_disponibilite',
                        'en_intervention'
                    )
                    ->count(),

            'ambulances_maintenance' =>
                Ambulance::query()
                    ->where(
                        'statut_technique',
                        'maintenance'
                    )
                    ->count(),

            'ambulances_hors_service' =>
                Ambulance::query()
                    ->where(
                        'statut_technique',
                        'hors_service'
                    )
                    ->count(),

            'interventions_actives' =>
                Intervention::query()
                    ->actives()
                    ->count(),

            'interventions_terminees' =>
                Intervention::query()
                    ->terminees()
                    ->count(),

            'ambulanciers_total' =>
                User::query()
                    ->ambulanciers()
                    ->count(),

            'ambulanciers_actifs' =>
                User::query()
                    ->ambulanciers()
                    ->actifs()
                    ->count(),

            'etudiants_total' =>
                Etudiant::count(),

            'utilisateurs_actifs' =>
                User::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'temps_moyen_intervention' =>
                $this
                    ->getTempsMoyenIntervention(),
                ];
            }
        );

        /*
        |--------------------------------------------------------------------------
        | AMBULANCES DISPONIBLES
        |--------------------------------------------------------------------------
        */

        $ambulancesDisponibles =
            $this
                ->ambulancesDispatchablesQuery()
                ->with([
                    'affectationsService' =>
                        fn ($query) =>
                            $query
                                ->actives()
                                ->with(
                                    'ambulancier'
                                )
                                ->latest(
                                    'debut_service'
                                ),
                ])
                ->orderBy(
                    'immatriculation'
                )
                ->limit(5)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | FILE D'ATTENTE
        |--------------------------------------------------------------------------
        */

        $fileAttente =
            $this
                ->alertesEnAttentePrioriseesQuery()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',
                ])
                ->limit(10)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | ALERTES CRITIQUES
        |--------------------------------------------------------------------------
        */

        $alertesCritiques =
            $this
                ->alertesCritiquesQuery()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',
                ])
                ->latest(
                    'date_heure'
                )
                ->limit(5)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | INTERVENTIONS ACTIVES
        |--------------------------------------------------------------------------
        */

        $interventionsActives =
            Intervention::query()
                ->actives()
                ->with([
                    'alerte',
                    'ambulance',
                    'ambulancier',
                ])
                ->latest(
                    'affectee_at'
                )
                ->limit(6)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | ACTIVITÉ RÉCENTE
        |--------------------------------------------------------------------------
        */

        $alertesRecentes =
            Alerte::query()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',
                ])
                ->latest(
                    'date_heure'
                )
                ->limit(6)
                ->get();

        return view(
            'dashboard.admin',
            compact(
                'stats',
                'ambulancesDisponibles',
                'fileAttente',
                'alertesCritiques',
                'interventionsActives',
                'alertesRecentes'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBULANCIER
    |--------------------------------------------------------------------------
    */

    protected function dashboardAmbulancier(
        User $user
    ) {
        $affectationActive =
            AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->with(
                    'ambulance'
                )
                ->latest(
                    'debut_service'
                )
                ->first();

        $ambulanceService =
            $affectationActive
                ?->ambulance;

        $interventionActive =
            Intervention::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->with([
                    'alerte',
                    'ambulance',
                    'ambulancier',
                ])
                ->latest(
                    'affectee_at'
                )
                ->first();

        $interventionsQuery =
            Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                );

        $statsAmbulancier = [
            'interventions_totales' =>
                (clone $interventionsQuery)
                    ->count(),

            'interventions_en_cours' =>
                (clone $interventionsQuery)
                    ->actives()
                    ->count(),

            'interventions_terminees' =>
                (clone $interventionsQuery)
                    ->where(
                        'statut',
                        Intervention::STATUT_TERMINEE
                    )
                    ->count(),

            'interventions_refusees' =>
                (clone $interventionsQuery)
                    ->where(
                        'statut',
                        Intervention::STATUT_REFUSEE
                    )
                    ->count(),

            'temps_moyen_intervention' =>
                $this
                    ->getTempsMoyenIntervention(
                        $user->id
                    ),
        ];

        $interventionsRecentes =
            Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->with([
                    'alerte',
                    'ambulance',
                ])
                ->latest(
                    'affectee_at'
                )
                ->limit(6)
                ->get();

        return view(
            'dashboard.ambulancier',
            compact(
                'affectationActive',
                'ambulanceService',
                'interventionActive',
                'interventionsRecentes',
                'statsAmbulancier'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ÉTUDIANT
    |--------------------------------------------------------------------------
    */

    protected function dashboardEtudiant(
        User $user
    ) {
        $etudiant =
            $user->etudiant;

        if (!$etudiant) {
            return view(
                'dashboard.etudiant',
                [
                    'etudiant' =>
                        null,

                    'statsEtudiant' => [
                        'total' =>
                            0,

                        'en_cours' =>
                            0,

                        'terminees' =>
                            0,

                        'annulees' =>
                            0,
                    ],

                    /*
                     * Pas de statistiques globales
                     * sur la flotte côté étudiant.
                     */
                    'stats' =>
                        [],

                    'alertesRecentes' =>
                        collect(),

                    'alerteActive' =>
                        null,

                    'interventionActive' =>
                        null,
                ]
            );
        }

        $alertesQuery =
            $this->alertesPourEtudiantQuery(
                $user,
                $etudiant
            );

        $statsEtudiant = [
            'total' =>
                (clone $alertesQuery)
                    ->count(),

            'en_cours' =>
                (clone $alertesQuery)
                    ->whereNotIn(
                        'statut_v2',
                        [
                            'cloturee',
                            'annulee',
                        ]
                    )
                    ->count(),

            'terminees' =>
                (clone $alertesQuery)
                    ->where(
                        'statut_v2',
                        'cloturee'
                    )
                    ->count(),

            'annulees' =>
                (clone $alertesQuery)
                    ->where(
                        'statut_v2',
                        'annulee'
                    )
                    ->count(),
        ];

        $alertesRecentes =
            (clone $alertesQuery)
                ->latest(
                    'date_heure'
                )
                ->limit(6)
                ->get();

        $alerteActive =
            (clone $alertesQuery)
                ->whereNotIn(
                    'statut_v2',
                    [
                        'cloturee',
                        'annulee',
                    ]
                )
                ->latest(
                    'date_heure'
                )
                ->first();

        $interventionActive =
            null;

        if ($alerteActive) {
            $interventionActive =
                Intervention::query()
                    ->actives()
                    ->where(
                        'alerte_id',
                        $alerteActive->id
                    )
                    ->with([
                        'ambulance',
                        'ambulancier',
                    ])
                    ->latest(
                        'affectee_at'
                    )
                    ->first();
        }

        /*
         * Les informations globales de flotte
         * ne sont pas exposées à l'étudiant.
         */
        $stats = [];

        return view(
            'dashboard.etudiant',
            compact(
                'etudiant',
                'stats',
                'statsEtudiant',
                'alertesRecentes',
                'alerteActive',
                'interventionActive'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATS JSON
    |--------------------------------------------------------------------------
    */

    public function stats(
        Request $request
    ): JsonResponse {
        $user =
            $request->user();

        if (!$user) {
            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Utilisateur non authentifié.',
                ],
                401
            );
        }

        return match (true) {
            $user->isAdmin() =>
                $this
                    ->statsAdminJson(),

            $user->isAmbulancier() =>
                $this
                    ->statsAmbulancierJson(
                        $user,
                        $request
                    ),

            $user->isEtudiant() =>
                $this
                    ->statsEtudiantJson(
                        $user
                    ),

            default =>
                response()->json(
                    [
                        'success' =>
                            false,

                        'message' =>
                            'Accès non autorisé.',
                    ],
                    403
                ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN JSON
    |--------------------------------------------------------------------------
    */

    protected function statsAdminJson(): JsonResponse
    {
        return response()->json([
            'success' =>
                true,

            'data' => [
                'alertes' => [
                    'total' =>
                        Alerte::count(),

                    'en_cours' =>
                        Alerte::query()
                            ->whereNotIn(
                                'statut_v2',
                                [
                                    'cloturee',
                                    'annulee',
                                ]
                            )
                            ->count(),

                    'terminees' =>
                        Alerte::query()
                            ->where(
                                'statut_v2',
                                'cloturee'
                            )
                            ->count(),

                    'annulees' =>
                        Alerte::query()
                            ->where(
                                'statut_v2',
                                'annulee'
                            )
                            ->count(),

                    'aujourdhui' =>
                        Alerte::query()
                            ->whereDate(
                                'date_heure',
                                today()
                            )
                            ->count(),

                    'critiques' =>
                        $this
                            ->alertesCritiquesQuery()
                            ->count(),

                    'en_attente_ressource' =>
                        $this
                            ->alertesEnAttentePrioriseesQuery()
                            ->count(),

                    'en_dispatch' =>
                        Alerte::query()
                            ->where(
                                'statut_v2',
                                'en_dispatch'
                            )
                            ->count(),
                ],

                'ambulances' => [
                    'total' =>
                        Ambulance::count(),

                    'disponibles' =>
                        $this
                            ->ambulancesDispatchablesQuery()
                            ->count(),

                    'en_intervention' =>
                        Ambulance::query()
                            ->where(
                                'statut_disponibilite',
                                'en_intervention'
                            )
                            ->count(),

                    'maintenance' =>
                        Ambulance::query()
                            ->where(
                                'statut_technique',
                                'maintenance'
                            )
                            ->count(),

                    'hors_service' =>
                        Ambulance::query()
                            ->where(
                                'statut_technique',
                                'hors_service'
                            )
                            ->count(),
                ],

                'interventions' => [
                    'total' =>
                        Intervention::count(),

                    'actives' =>
                        Intervention::query()
                            ->actives()
                            ->count(),

                    'terminees' =>
                        Intervention::query()
                            ->terminees()
                            ->count(),

                    'temps_moyen' =>
                        $this
                            ->getTempsMoyenIntervention(),
                ],

                'utilisateurs' => [
                    'ambulanciers' =>
                        User::query()
                            ->ambulanciers()
                            ->count(),

                    'ambulanciers_actifs' =>
                        User::query()
                            ->ambulanciers()
                            ->actifs()
                            ->count(),

                    'etudiants' =>
                        Etudiant::count(),

                    'actifs' =>
                        User::query()
                            ->where(
                                'is_active',
                                true
                            )
                            ->count(),
                ],
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AMBULANCIER JSON
    |--------------------------------------------------------------------------
    */

    protected function statsAmbulancierJson(
        User $user,
        Request $request
    ): JsonResponse {
        $query =
            Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                );

        $affectationActive =
            AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->with(
                    'ambulance'
                )
                ->latest(
                    'debut_service'
                )
                ->first();

        return response()->json([
            'success' =>
                true,

            'data' => [
                'ambulancier' => [
                    'interventions_totales' =>
                        (clone $query)
                            ->count(),

                    'interventions_en_cours' =>
                        (clone $query)
                            ->actives()
                            ->count(),

                    'interventions_terminees' =>
                        (clone $query)
                            ->where(
                                'statut',
                                Intervention::STATUT_TERMINEE
                            )
                            ->count(),

                    'interventions_refusees' =>
                        (clone $query)
                            ->where(
                                'statut',
                                Intervention::STATUT_REFUSEE
                            )
                            ->count(),

                    'temps_moyen_intervention' =>
                        $this
                            ->getTempsMoyenIntervention(
                                $user->id
                            ),
                ],

                'service' => [
                    'actif' =>
                        (bool)
                        $affectationActive,

                    /*
                     * On ne sérialise plus directement
                     * le modèle Eloquent Ambulance.
                     */
                    'ambulance' =>
                        $affectationActive
                            ?->ambulance
                            ? (new AmbulanceResource(
                                $affectationActive
                                    ->ambulance
                            ))->resolve(
                                $request
                            )
                            : null,
                ],
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ÉTUDIANT JSON
    |--------------------------------------------------------------------------
    */

    protected function statsEtudiantJson(
        User $user
    ): JsonResponse {
        $etudiant =
            $user->etudiant;

        if (!$etudiant) {
            return response()->json([
                'success' =>
                    true,

                'data' => [
                    'etudiant' => [
                        'alertes' =>
                            0,

                        'alertes_en_cours' =>
                            0,

                        'alertes_terminees' =>
                            0,

                        'alertes_annulees' =>
                            0,
                    ],
                ],
            ]);
        }

        $query =
            $this->alertesPourEtudiantQuery(
                $user,
                $etudiant
            );

        return response()->json([
            'success' =>
                true,

            'data' => [
                'etudiant' => [
                    'alertes' =>
                        (clone $query)
                            ->count(),

                    'alertes_en_cours' =>
                        (clone $query)
                            ->whereNotIn(
                                'statut_v2',
                                [
                                    'cloturee',
                                    'annulee',
                                ]
                            )
                            ->count(),

                    'alertes_terminees' =>
                        (clone $query)
                            ->where(
                                'statut_v2',
                                'cloturee'
                            )
                            ->count(),

                    'alertes_annulees' =>
                        (clone $query)
                            ->where(
                                'statut_v2',
                                'annulee'
                            )
                            ->count(),
                ],
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVITÉ RÉCENTE
    |--------------------------------------------------------------------------
    */

    public function activiteRecente(
        Request $request
    ): JsonResponse {
        $user =
            $request->user();

        if (!$user) {
            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Utilisateur non authentifié.',
                ],
                401
            );
        }

        $limit =
            max(
                1,
                min(
                    (int) $request->input(
                        'limit',
                        10
                    ),
                    50
                )
            );

        $query =
            Alerte::query();

        /*
        |--------------------------------------------------------------------------
        | ÉTUDIANT
        |--------------------------------------------------------------------------
        */

        if ($user->isEtudiant()) {
            $etudiant =
                $user->etudiant;

            if (!$etudiant) {
                return response()->json([
                    'success' =>
                        true,

                    'data' =>
                        [],
                ]);
            }

            $query =
                $this
                    ->alertesPourEtudiantQuery(
                        $user,
                        $etudiant
                    );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBULANCIER
        |--------------------------------------------------------------------------
        |
        | Alerte active :
        | uniquement si l'utilisateur possède l'intervention active.
        |
        | Alerte finale :
        | historique autorisé s'il a effectivement participé.
        |
        */

        if ($user->isAmbulancier()) {
            $query =
                $this
                    ->restreindreAlertesPourAmbulancier(
                        $query,
                        $user
                    );
        }

        /*
        |--------------------------------------------------------------------------
        | DONNÉES
        |--------------------------------------------------------------------------
        */

        $alertes =
            $query
                ->with([
                    'etudiant',
                    'victimeEtudiant',
                ])
                ->latest(
                    'date_heure'
                )
                ->limit(
                    $limit
                )
                ->get();

        $data =
            $alertes->map(
                function (
                    Alerte $alerte
                ) {
                    $niveau =
                        $this
                            ->niveauEffectifAlerte(
                                $alerte
                            );

                    return [
                        'id' =>
                            $alerte->id,

                        'reference' =>
                            $alerte->reference,

                        'patient' =>
                            $this
                                ->nomVictimeAlerte(
                                    $alerte
                                ),

                        'description' =>
                            $alerte
                                ->description_etat,

                        'localisation' =>
                            $alerte
                                ->localisation,

                        'niveau' =>
                            $niveau,

                        'statut' =>
                            $alerte
                                ->statut_v2,

                        'statut_label' =>
                            $this
                                ->alerteStatutLabel(
                                    $alerte
                                        ->statut_v2
                                ),

                        'date' =>
                            $alerte
                                ->date_heure
                                ?->diffForHumans(),

                        'date_iso' =>
                            $alerte
                                ->date_heure
                                ?->toIso8601String(),
                    ];
                }
            );

        return response()->json([
            'success' =>
                true,

            'data' =>
                $data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GRAPHIQUES
    |--------------------------------------------------------------------------
    */

    public function graphiques(
        Request $request
    ): JsonResponse {
        $user =
            $request->user();

        if (!$user) {
            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Utilisateur non authentifié.',
                ],
                401
            );
        }

        $periode =
            max(
                7,
                min(
                    (int) $request->input(
                        'periode',
                        30
                    ),
                    365
                )
            );

        try {
            /*
            |--------------------------------------------------------------------------
            | AMBULANCIER
            |--------------------------------------------------------------------------
            */

            if ($user->isAmbulancier()) {
                return $this
                    ->graphiquesAmbulancier(
                        $user,
                        $periode
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | ADMIN / ÉTUDIANT
            |--------------------------------------------------------------------------
            */

            $query =
                Alerte::query();

            if ($user->isEtudiant()) {
                $etudiant =
                    $user->etudiant;

                if (!$etudiant) {
                    return response()->json([
                        'success' =>
                            true,

                        'data' => [
                            'type' =>
                                'alertes',

                            'alertes_par_jour' =>
                                $this
                                    ->emptyDailySeries(
                                        $periode
                                    ),

                            'alertes_par_statut' =>
                                $this
                                    ->emptyAlertStatusSeries(),

                            'periode' =>
                                $periode,
                        ],
                    ]);
                }

                $query =
                    $this
                        ->alertesPourEtudiantQuery(
                            $user,
                            $etudiant
                        );
            }

            $alertesParJour =
                $this
                    ->alertesParJour(
                        clone $query,
                        $periode
                    );

            $parStatut =
                (clone $query)
                    ->select(
                        'statut_v2',
                        DB::raw(
                            'COUNT(*) AS total'
                        )
                    )
                    ->groupBy(
                        'statut_v2'
                    )
                    ->pluck(
                        'total',
                        'statut_v2'
                    );

            $statutsData =
                collect(
                    $this
                        ->alertStatusLabels()
                )
                    ->map(
                        fn (
                            string $label,
                            string $statut
                        ) => [
                            'statut' =>
                                $statut,

                            'label' =>
                                $label,

                            'total' =>
                                (int) (
                                    $parStatut[
                                        $statut
                                    ]
                                    ?? 0
                                ),
                        ]
                    )
                    ->values();

            return response()->json([
                'success' =>
                    true,

                'data' => [
                    'type' =>
                        'alertes',

                    'alertes_par_jour' =>
                        $alertesParJour,

                    'alertes_par_statut' =>
                        $statutsData,

                    'periode' =>
                        $periode,
                ],
            ]);

        } catch (Throwable $e) {
            Log::error(
                'Dashboard graphiques',
                [
                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Impossible de charger les graphiques.',
                ],
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GRAPHIQUES AMBULANCIER
    |--------------------------------------------------------------------------
    */

    protected function graphiquesAmbulancier(
        User $user,
        int $periode
    ): JsonResponse {
        $query =
            Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                );

        $parJour =
            (clone $query)
                ->select(
                    DB::raw(
                        'DATE(affectee_at) AS date'
                    ),
                    DB::raw(
                        'COUNT(*) AS total'
                    )
                )
                ->whereNotNull(
                    'affectee_at'
                )
                ->whereDate(
                    'affectee_at',
                    '>=',
                    now()
                        ->subDays(
                            $periode - 1
                        )
                        ->toDateString()
                )
                ->groupBy(
                    'date'
                )
                ->orderBy(
                    'date'
                )
                ->get()
                ->keyBy(
                    'date'
                );

        $dates =
            collect();

        for (
            $i = $periode - 1;
            $i >= 0;
            $i--
        ) {
            $date =
                now()
                    ->subDays(
                        $i
                    )
                    ->format(
                        'Y-m-d'
                    );

            $dates->push([
                'date' =>
                    $date,

                'total' =>
                    (int) (
                        $parJour[
                            $date
                        ]->total
                        ?? 0
                    ),
            ]);
        }

        $parStatut =
            (clone $query)
                ->select(
                    'statut',
                    DB::raw(
                        'COUNT(*) AS total'
                    )
                )
                ->groupBy(
                    'statut'
                )
                ->pluck(
                    'total',
                    'statut'
                );

        $statuts =
            collect([
                Intervention::STATUT_AFFECTEE =>
                    'Affectée',

                Intervention::STATUT_ACCEPTEE =>
                    'Acceptée',

                Intervention::STATUT_EN_ROUTE =>
                    'En route',

                Intervention::STATUT_SUR_PLACE =>
                    'Sur place',

                Intervention::STATUT_PRISE_EN_CHARGE =>
                    'Prise en charge',

                Intervention::STATUT_EN_TRANSPORT =>
                    'En transport',

                Intervention::STATUT_TERMINEE =>
                    'Terminée',

                Intervention::STATUT_REFUSEE =>
                    'Refusée',

                Intervention::STATUT_ANNULEE =>
                    'Annulée',
            ])
                ->map(
                    fn (
                        string $label,
                        string $statut
                    ) => [
                        'statut' =>
                            $statut,

                        'label' =>
                            $label,

                        'total' =>
                            (int) (
                                $parStatut[
                                    $statut
                                ]
                                ?? 0
                            ),
                    ]
                )
                ->values();

        return response()->json([
            'success' =>
                true,

            'data' => [
                'type' =>
                    'interventions',

                'interventions_par_jour' =>
                    $dates,

                'interventions_par_statut' =>
                    $statuts,

                'periode' =>
                    $periode,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DONNÉES ADMIN JSON
    |--------------------------------------------------------------------------
    */

    public function dashboardData(
        Request $request
    ): JsonResponse {
        $user =
            $request->user();

        if (
            !$user
            ||
            !$user->isAdmin()
        ) {
            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Accès non autorisé.',
                ],
                403
            );
        }

        try {
            /*
            |--------------------------------------------------------------------------
            | AMBULANCES DISPONIBLES
            |--------------------------------------------------------------------------
            */

            $ambulancesDisponibles =
                $this
                    ->ambulancesDispatchablesQuery()
                    ->with([
                        'affectationsService' =>
                            fn ($query) =>
                                $query
                                    ->actives()
                                    ->with(
                                        'ambulancier'
                                    )
                                    ->latest(
                                        'debut_service'
                                    ),
                    ])
                    ->orderBy(
                        'immatriculation'
                    )
                    ->limit(5)
                    ->get()
                    ->map(
                        function (
                            Ambulance $ambulance
                        ) {
                            $affectation =
                                $ambulance
                                    ->affectationsService
                                    ->first();

                            return [
                                'id' =>
                                    $ambulance->id,

                                'immatriculation' =>
                                    $ambulance
                                        ->immatriculation,

                                'marque' =>
                                    $ambulance
                                        ->marque,

                                'modele' =>
                                    $ambulance
                                        ->modele,

                                'ambulancier' =>
                                    $affectation
                                        ?->ambulancier
                                        ?->name,

                                'statut_technique' =>
                                    $ambulance
                                        ->statut_technique,

                                'statut_disponibilite' =>
                                    $ambulance
                                        ->statut_disponibilite,
                            ];
                        }
                    );

            /*
            |--------------------------------------------------------------------------
            | FILE D'ATTENTE
            |--------------------------------------------------------------------------
            */

            $fileAttente =
                $this
                    ->alertesEnAttentePrioriseesQuery()
                    ->with([
                        'etudiant',
                        'demandeur',
                        'victimeEtudiant.user',
                    ])
                    ->limit(10)
                    ->get()
                    ->values()
                    ->map(
                        function (
                            Alerte $alerte,
                            int $index
                        ) {
                            return $this
                                ->transformerAlerteFileAttente(
                                    $alerte,
                                    $index + 1
                                );
                        }
                    );

            /*
            |--------------------------------------------------------------------------
            | ALERTES CRITIQUES
            |--------------------------------------------------------------------------
            */

            $alertesCritiques =
                $this
                    ->alertesCritiquesQuery()
                    ->with([
                        'etudiant',
                        'demandeur',
                        'victimeEtudiant.user',
                    ])
                    ->latest(
                        'date_heure'
                    )
                    ->limit(5)
                    ->get()
                    ->map(
                        function (
                            Alerte $alerte
                        ) {
                            return [
                                'id' =>
                                    $alerte->id,

                                'reference' =>
                                    $alerte
                                        ->reference,

                                'patient' =>
                                    $this
                                        ->nomVictimeAlerte(
                                            $alerte
                                        ),

                                'localisation' =>
                                    $alerte
                                        ->localisation,

                                'statut' =>
                                    $alerte
                                        ->statut_v2,

                                'statut_label' =>
                                    $this
                                        ->alerteStatutLabel(
                                            $alerte
                                                ->statut_v2
                                        ),

                                'niveau' =>
                                    $this
                                        ->niveauEffectifAlerte(
                                            $alerte
                                        ),

                                'date' =>
                                    $alerte
                                        ->date_heure
                                        ?->diffForHumans(),
                            ];
                        }
                    );

            return response()->json([
                'success' =>
                    true,

                'data' => [
                    'ambulances_disponibles' =>
                        $ambulancesDisponibles,

                    'file_attente' =>
                        $fileAttente,

                    'alertes_critiques' =>
                        $alertesCritiques,

                    'stats' => [
                        'admins' =>
                            User::query()
                                ->where(
                                    'role',
                                    'administrateur'
                                )
                                ->count(),

                        'ambulanciers' =>
                            User::query()
                                ->ambulanciers()
                                ->count(),

                        'ambulanciers_actifs' =>
                            User::query()
                                ->ambulanciers()
                                ->actifs()
                                ->count(),

                        'etudiants' =>
                            Etudiant::count(),

                        'utilisateurs_actifs' =>
                            User::query()
                                ->where(
                                    'is_active',
                                    true
                                )
                                ->count(),

                        'alertes_en_attente_ressource' =>
                            $this
                                ->alertesEnAttentePrioriseesQuery()
                                ->count(),

                        'alertes_en_dispatch' =>
                            Alerte::query()
                                ->where(
                                    'statut_v2',
                                    'en_dispatch'
                                )
                                ->count(),
                    ],
                ],
            ]);

        } catch (Throwable $e) {
            Log::error(
                'Dashboard data admin',
                [
                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return response()->json(
                [
                    'success' =>
                        false,

                    'message' =>
                        'Impossible de charger les données du tableau de bord.',
                ],
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTES DE L'ÉTUDIANT
    |--------------------------------------------------------------------------
    */

    protected function alertesPourEtudiantQuery(
        User $user,
        Etudiant $etudiant
    ): Builder {
        return Alerte::query()
            ->where(
                function (
                    Builder $query
                ) use (
                    $user,
                    $etudiant
                ) {
                    /*
                     * Alerte signalée par l'étudiant.
                     */
                    $query
                        ->where(
                            'demandeur_user_id',
                            $user->id
                        )

                        /*
                         * Victime V2.
                         */
                        ->orWhere(
                            'victime_etudiant_id',
                            $etudiant->id
                        )

                        /*
                         * Victime V1.
                         */
                        ->orWhere(
                            function (
                                Builder $query
                            ) use (
                                $etudiant
                            ) {
                                $query
                                    ->whereNull(
                                        'victime_etudiant_id'
                                    )
                                    ->where(
                                        'etudiant_id',
                                        $etudiant->id
                                    );
                            }
                        );
                }
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RESTRICTION ALERTES AMBULANCIER
    |--------------------------------------------------------------------------
    |
    | Une alerte active n'est accessible que si l'ambulancier
    | possède actuellement l'intervention active.
    |
    | Une alerte finale reste visible à un ambulancier ayant
    | réellement participé à une intervention liée.
    |
    */

    protected function restreindreAlertesPourAmbulancier(
        Builder $query,
        User $user
    ): Builder {
        return $query->where(
            function (
                Builder $query
            ) use (
                $user
            ) {
                /*
                |--------------------------------------------------------------------------
                | ALERTE ACTIVE
                |--------------------------------------------------------------------------
                */

                $query
                    ->where(
                        function (
                            Builder $query
                        ) {
                            $query
                                /*
                                 * V2 active.
                                 */
                                ->where(
                                    function (
                                        Builder $query
                                    ) {
                                        $query
                                            ->whereNotNull(
                                                'statut_v2'
                                            )
                                            ->whereNotIn(
                                                'statut_v2',
                                                [
                                                    'cloturee',
                                                    'annulee',
                                                ]
                                            );
                                    }
                                )

                                /*
                                 * V1 active.
                                 */
                                ->orWhere(
                                    function (
                                        Builder $query
                                    ) {
                                        $query
                                            ->whereNull(
                                                'statut_v2'
                                            )
                                            ->where(
                                                function (
                                                    Builder $query
                                                ) {
                                                    $query
                                                        ->whereNull(
                                                            'statut'
                                                        )
                                                        ->orWhereNotIn(
                                                            'statut',
                                                            [
                                                                'terminee',
                                                                'annulee',
                                                            ]
                                                        );
                                                }
                                            );
                                    }
                                );
                        }
                    )
                    ->whereHas(
                        'interventions',
                        function (
                            $interventions
                        ) use (
                            $user
                        ) {
                            $interventions
                                ->where(
                                    'ambulancier_user_id',
                                    $user->id
                                )
                                ->actives();
                        }
                    )

                    /*
                    |--------------------------------------------------------------------------
                    | OU ALERTE FINALE
                    |--------------------------------------------------------------------------
                    */

                    ->orWhere(
                        function (
                            Builder $query
                        ) use (
                            $user
                        ) {
                            $query
                                ->where(
                                    function (
                                        Builder $query
                                    ) {
                                        $query
                                            /*
                                             * V2 finale.
                                             */
                                            ->whereIn(
                                                'statut_v2',
                                                [
                                                    'cloturee',
                                                    'annulee',
                                                ]
                                            )

                                            /*
                                             * V1 finale.
                                             */
                                            ->orWhere(
                                                function (
                                                    Builder $query
                                                ) {
                                                    $query
                                                        ->whereNull(
                                                            'statut_v2'
                                                        )
                                                        ->whereIn(
                                                            'statut',
                                                            [
                                                                'terminee',
                                                                'annulee',
                                                            ]
                                                        );
                                                }
                                            );
                                    }
                                )
                                ->whereHas(
                                    'interventions',
                                    function (
                                        $interventions
                                    ) use (
                                        $user
                                    ) {
                                        $interventions
                                            ->where(
                                                'ambulancier_user_id',
                                                $user->id
                                            );
                                    }
                                );
                        }
                    );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILE D'ATTENTE PRIORISÉE
    |--------------------------------------------------------------------------
    */

    protected function alertesEnAttentePrioriseesQuery(): Builder
    {
        return Alerte::query()
            ->where(
                'statut_v2',
                'en_attente_ressource'
            )
            ->whereDoesntHave(
                'interventions',
                fn ($query) =>
                    $query->actives()
            )
            ->orderByRaw(
                "
                CASE
                    WHEN COALESCE(
                        niveau_evalue,
                        niveau_signale,
                        niveau_urgence,
                        'normale'
                    ) = 'critique'
                        THEN 1

                    WHEN COALESCE(
                        niveau_evalue,
                        niveau_signale,
                        niveau_urgence,
                        'normale'
                    ) = 'elevee'
                        THEN 2

                    ELSE 3
                END ASC
                "
            )
            ->orderBy(
                'created_at',
                'asc'
            )
            ->orderBy(
                'id',
                'asc'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTES CRITIQUES
    |--------------------------------------------------------------------------
    */

    protected function alertesCritiquesQuery(): Builder
    {
        return Alerte::query()
            ->where(
                function (
                    Builder $query
                ) {
                    $query
                        ->where(
                            'niveau_evalue',
                            'critique'
                        )
                        ->orWhere(
                            function (
                                Builder $query
                            ) {
                                $query
                                    ->whereNull(
                                        'niveau_evalue'
                                    )
                                    ->where(
                                        'niveau_signale',
                                        'critique'
                                    );
                            }
                        )
                        ->orWhere(
                            function (
                                Builder $query
                            ) {
                                $query
                                    ->whereNull(
                                        'niveau_evalue'
                                    )
                                    ->whereNull(
                                        'niveau_signale'
                                    )
                                    ->where(
                                        'niveau_urgence',
                                        'critique'
                                    );
                            }
                        );
                }
            )
            ->whereNotIn(
                'statut_v2',
                [
                    'cloturee',
                    'annulee',
                ]
            );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBULANCES DISPATCHABLES
    |--------------------------------------------------------------------------
    */

    protected function ambulancesDispatchablesQuery(): Builder
    {
        return Ambulance::query()
            ->disponible()
            ->whereNotNull(
                'latitude'
            )
            ->whereNotNull(
                'longitude'
            )
            ->whereHas(
                'affectationsService',
                fn ($query) =>
                    $query->actives()
            )
            ->whereDoesntHave(
                'interventions',
                fn ($query) =>
                    $query->actives()
            );
    }

    /*
    |--------------------------------------------------------------------------
    | NIVEAU EFFECTIF
    |--------------------------------------------------------------------------
    */

    protected function niveauEffectifAlerte(
        Alerte $alerte
    ): string {
        return
            $alerte->niveau_evalue
            ?? $alerte->niveau_signale
            ?? $alerte->niveau_urgence
            ?? 'normale';
    }

    /*
    |--------------------------------------------------------------------------
    | NOM DE LA VICTIME
    |--------------------------------------------------------------------------
    */

    protected function nomVictimeAlerte(
        Alerte $alerte
    ): string {
        /*
         * Données directes V2.
         */
        $nomDirect =
            trim(
                ($alerte->victime_prenom ?? '')
                . ' '
                . ($alerte->victime_nom ?? '')
            );

        if ($nomDirect !== '') {
            return $nomDirect;
        }

        /*
         * Relation victime V2.
         */
        if ($alerte->victimeEtudiant) {
            $nomVictime =
                trim(
                    (
                        $alerte
                            ->victimeEtudiant
                            ->prenom
                        ?? ''
                    )
                    . ' '
                    . (
                        $alerte
                            ->victimeEtudiant
                            ->nom
                        ?? ''
                    )
                );

            if ($nomVictime !== '') {
                return $nomVictime;
            }
        }

        /*
         * Compatibilité V1.
         */
        if ($alerte->etudiant) {
            $nomEtudiant =
                trim(
                    (
                        $alerte
                            ->etudiant
                            ->prenom
                        ?? ''
                    )
                    . ' '
                    . (
                        $alerte
                            ->etudiant
                            ->nom
                        ?? ''
                    )
                );

            if ($nomEtudiant !== '') {
                return $nomEtudiant;
            }
        }

        return 'Non renseigné';
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSFORMATION FILE D'ATTENTE
    |--------------------------------------------------------------------------
    */

    protected function transformerAlerteFileAttente(
        Alerte $alerte,
        int $position
    ): array {
        $niveau =
            $this
                ->niveauEffectifAlerte(
                    $alerte
                );

        return [
            'position' =>
                $position,

            'id' =>
                $alerte->id,

            'reference' =>
                $alerte->reference
                ?? '#' . $alerte->id,

            'patient' =>
                $this
                    ->nomVictimeAlerte(
                        $alerte
                    ),

            'niveau' =>
                $niveau,

            'niveau_label' =>
                $this
                    ->niveauLabel(
                        $niveau
                    ),

            'reevaluee' =>
                $alerte
                    ->niveau_evalue
                !== null,

            'localisation' =>
                $alerte
                    ->localisation,

            'type_urgence' =>
                $alerte
                    ->type_urgence,

            'statut' =>
                $alerte
                    ->statut_v2,

            'statut_label' =>
                $this
                    ->alerteStatutLabel(
                        $alerte
                            ->statut_v2
                    ),

            'cree_il_y_a' =>
                $alerte
                    ->created_at
                    ?->diffForHumans(),

            'date_creation' =>
                $alerte
                    ->created_at
                    ?->toIso8601String(),

            'url' =>
                route(
                    'alertes.show',
                    [
                        'id' =>
                            $alerte->id,
                    ]
                ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL NIVEAU
    |--------------------------------------------------------------------------
    */

    protected function niveauLabel(
        ?string $niveau
    ): string {
        return match ($niveau) {
            'critique' =>
                'Critique',

            'elevee' =>
                'Élevée',

            default =>
                'Normale',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTES PAR JOUR
    |--------------------------------------------------------------------------
    */

    protected function alertesParJour(
        Builder $query,
        int $periode
    ): Collection {
        $grouped =
            $query
                ->select(
                    DB::raw(
                        'DATE(date_heure) AS date'
                    ),
                    DB::raw(
                        'COUNT(*) AS total'
                    )
                )
                ->whereDate(
                    'date_heure',
                    '>=',
                    now()
                        ->subDays(
                            $periode - 1
                        )
                        ->toDateString()
                )
                ->groupBy(
                    'date'
                )
                ->orderBy(
                    'date'
                )
                ->get()
                ->keyBy(
                    'date'
                );

        $dates =
            collect();

        for (
            $i = $periode - 1;
            $i >= 0;
            $i--
        ) {
            $date =
                now()
                    ->subDays(
                        $i
                    )
                    ->format(
                        'Y-m-d'
                    );

            $dates->push([
                'date' =>
                    $date,

                'total' =>
                    (int) (
                        $grouped[
                            $date
                        ]->total
                        ?? 0
                    ),
            ]);
        }

        return $dates;
    }

    /*
    |--------------------------------------------------------------------------
    | SÉRIE VIDE
    |--------------------------------------------------------------------------
    */

    protected function emptyDailySeries(
        int $periode
    ): Collection {
        return collect(
            range(
                $periode - 1,
                0
            )
        )->map(
            fn (
                int $days
            ) => [
                'date' =>
                    now()
                        ->subDays(
                            $days
                        )
                        ->format(
                            'Y-m-d'
                        ),

                'total' =>
                    0,
            ]
        );
    }

    protected function emptyAlertStatusSeries(): Collection
    {
        return collect(
            $this
                ->alertStatusLabels()
        )
            ->map(
                fn (
                    string $label,
                    string $statut
                ) => [
                    'statut' =>
                        $statut,

                    'label' =>
                        $label,

                    'total' =>
                        0,
                ]
            )
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | STATUTS V2
    |--------------------------------------------------------------------------
    */

    protected function alertStatusLabels(): array
    {
        return [
            'soumise' =>
                'Soumise',

            'validee' =>
                'Validée',

            'en_dispatch' =>
                'En dispatch',

            'en_attente_ressource' =>
                'Attente ressource',

            'affectee' =>
                'Affectée',

            'en_intervention' =>
                'En intervention',

            'cloturee' =>
                'Clôturée',

            'annulee' =>
                'Annulée',
        ];
    }

    protected function alerteStatutLabel(
        ?string $statut
    ): string {
        if (!$statut) {
            return 'Inconnu';
        }

        return
            $this
                ->alertStatusLabels()[
                    $statut
                ]
            ??
            ucfirst(
                str_replace(
                    '_',
                    ' ',
                    $statut
                )
            );
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYEN D'INTERVENTION
    |--------------------------------------------------------------------------
    */

    private function getTempsMoyenIntervention(
        ?int $ambulancierId = null
    ): ?float {
        $query =
            Intervention::query()
                ->where(
                    'statut',
                    Intervention::STATUT_TERMINEE
                )
                ->whereNotNull(
                    'affectee_at'
                )
                ->whereNotNull(
                    'terminee_at'
                );

        if ($ambulancierId !== null) {
            $query->where(
                'ambulancier_user_id',
                $ambulancierId
            );
        }

        $interventions =
            $query->get([
                'affectee_at',
                'terminee_at',
            ]);

        if ($interventions->isEmpty()) {
            return null;
        }

        $minutes =
            $interventions->sum(
                fn (
                    Intervention $intervention
                ) =>
                    $intervention
                        ->affectee_at
                        ->diffInSeconds(
                            $intervention
                                ->terminee_at
                        )
                    / 60
            );

        return round(
            $minutes
            /
            $interventions->count(),
            1
        );
    }
}
