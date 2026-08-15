<?php

namespace App\Http\Controllers;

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
        $user = auth()->user();

        abort_unless($user, 401);

        return match (true) {
            $user->isAdmin() =>
                $this->dashboardAdministrateur(),

            $user->isAmbulancier() =>
                $this->dashboardAmbulancier($user),

            $user->isEtudiant() =>
                $this->dashboardEtudiant($user),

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
         * KPI principaux.
         */
        $stats = [
            'alertes_total' =>
                Alerte::count(),

            'alertes_en_cours' =>
                Alerte::query()
                    ->whereNotIn(
                        'statut_v2',
                        ['cloturee', 'annulee']
                    )
                    ->count(),

            'alertes_aujourdhui' =>
                Alerte::query()
                    ->whereDate('date_heure', today())
                    ->count(),

            'alertes_critiques' =>
                $this->alertesCritiquesQuery()
                    ->count(),

            'ambulances_total' =>
                Ambulance::count(),

            /*
             * Ici "disponible" signifie réellement
             * utilisable par le moteur de dispatch.
             */
            'ambulances_disponibles' =>
                $this->ambulancesDispatchablesQuery()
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
                Intervention::actives()
                    ->count(),

            'interventions_terminees' =>
                Intervention::terminees()
                    ->count(),

            'ambulanciers_total' =>
                User::ambulanciers()
                    ->count(),

            'ambulanciers_actifs' =>
                User::ambulanciers()
                    ->actifs()
                    ->count(),

            'etudiants_total' =>
                Etudiant::count(),

            'utilisateurs_actifs' =>
                User::query()
                    ->where('is_active', true)
                    ->count(),

            'temps_moyen_intervention' =>
                $this->getTempsMoyenIntervention(),
        ];


        /*
         * Ressources immédiatement mobilisables.
         */
        $ambulancesDisponibles =
            $this->ambulancesDispatchablesQuery()
                ->with([
                    'affectationsService' =>
                        fn ($query) =>
                            $query
                                ->actives()
                                ->with('ambulancier')
                                ->latest('debut_service'),
                ])
                ->orderBy('immatriculation')
                ->limit(5)
                ->get();


        /*
         * Alertes critiques à traiter en priorité.
         */
        $alertesCritiques =
            $this->alertesCritiquesQuery()
                ->with([
                    'etudiant.user',
                ])
                ->latest('date_heure')
                ->limit(5)
                ->get();


        /*
         * Interventions actives.
         */
        $interventionsActives =
            Intervention::query()
                ->actives()
                ->with([
                    'alerte',
                    'ambulance',
                    'ambulancier',
                ])
                ->latest('affectee_at')
                ->limit(6)
                ->get();


        /*
         * Activité récente.
         */
        $alertesRecentes =
            Alerte::query()
                ->with('etudiant.user')
                ->latest('date_heure')
                ->limit(6)
                ->get();


        return view(
            'dashboard.admin',
            compact(
                'stats',
                'ambulancesDisponibles',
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
        /*
         * Affectation de service V2.
         *
         * C'est désormais la seule source métier pour savoir
         * quelle ambulance appartient au service de l'ambulancier.
         */
        $affectationActive =
            AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->with('ambulance')
                ->latest('debut_service')
                ->first();

        $ambulanceService =
            $affectationActive?->ambulance;


        /*
         * Intervention active personnelle.
         */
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
                ->latest('affectee_at')
                ->first();


        /*
         * Toutes les interventions de cet ambulancier.
         */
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
                $this->getTempsMoyenIntervention(
                    $user->id
                ),
        ];


        /*
         * Historique personnel.
         */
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
                ->latest('affectee_at')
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


        /*
         * Aucun profil étudiant.
         *
         * Aucune donnée appartenant à un autre étudiant
         * ne doit être retournée.
         */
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

                    'stats' => [
                        'ambulances_disponibles' =>
                            $this
                                ->ambulancesDispatchablesQuery()
                                ->count(),

                        'ambulances_total' =>
                            Ambulance::count(),
                    ],

                    'alertesRecentes' =>
                        collect(),

                    'alerteActive' =>
                        null,

                    'interventionActive' =>
                        null,
                ]
            );
        }


        /*
         * Toutes les données personnelles partent
         * obligatoirement de cette requête.
         */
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


        /*
         * Dernières alertes personnelles.
         */
        $alertesRecentes =
            (clone $alertesQuery)
                ->latest('date_heure')
                ->limit(6)
                ->get();


        /*
         * Urgence active la plus récente.
         */
        $alerteActive =
            (clone $alertesQuery)
                ->whereNotIn(
                    'statut_v2',
                    [
                        'cloturee',
                        'annulee',
                    ]
                )
                ->latest('date_heure')
                ->first();


        /*
         * Intervention active liée à l'alerte.
         *
         * Plus de ->estActive() inventé ici.
         */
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
                    ->latest('affectee_at')
                    ->first();
        }


        /*
         * Informations globales non sensibles.
         */
        $stats = [
            'ambulances_disponibles' =>
                $this
                    ->ambulancesDispatchablesQuery()
                    ->count(),

            'ambulances_total' =>
                Ambulance::count(),
        ];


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
                $this->statsAdminJson(),

            $user->isAmbulancier() =>
                $this->statsAmbulancierJson(
                    $user
                ),

            $user->isEtudiant() =>
                $this->statsEtudiantJson(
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
                        Intervention::actives()
                            ->count(),

                    'terminees' =>
                        Intervention::terminees()
                            ->count(),

                    'temps_moyen' =>
                        $this
                            ->getTempsMoyenIntervention(),
                ],

                'utilisateurs' => [
                    'ambulanciers' =>
                        User::ambulanciers()
                            ->count(),

                    'ambulanciers_actifs' =>
                        User::ambulanciers()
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
        User $user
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
                ->with('ambulance')
                ->latest('debut_service')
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
                        (bool) $affectationActive,

                    'ambulance' =>
                        $affectationActive
                            ?->ambulance,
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

                    'secours' => [
                        'ambulances_disponibles' =>
                            $this
                                ->ambulancesDispatchablesQuery()
                                ->count(),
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

                'secours' => [
                    'ambulances_disponibles' =>
                        $this
                            ->ambulancesDispatchablesQuery()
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
         * Étudiant :
         * ses alertes seulement.
         */
        if ($user->isEtudiant()) {
            if (!$user->etudiant) {
                return response()->json([
                    'success' =>
                        true,

                    'data' =>
                        [],
                ]);
            }

            $query =
                $this->alertesPourEtudiantQuery(
                    $user,
                    $user->etudiant
                );
        }


        /*
         * Ambulancier :
         * uniquement ses interventions.
         */
        if ($user->isAmbulancier()) {
            $query->whereHas(
                'interventions',
                fn ($interventions) =>
                    $interventions->where(
                        'ambulancier_user_id',
                        $user->id
                    )
            );
        }


        $alertes =
            $query
                ->with('etudiant')
                ->latest('date_heure')
                ->limit($limit)
                ->get();


        $data =
            $alertes->map(
                function (
                    Alerte $alerte
                ) {
                    $etudiant =
                        $alerte->etudiant;

                    $nom =
                        $etudiant
                            ? trim(
                                ($etudiant->prenom ?? '')
                                .' '
                                .($etudiant->nom ?? '')
                            )
                            : null;

                    $niveau =
                        $alerte->niveau_evalue
                        ?: $alerte->niveau_signale
                        ?: 'normale';

                    return [
                        'id' =>
                            $alerte->id,

                        'reference' =>
                            $alerte->reference,

                        'patient' =>
                            $nom ?: 'Non renseigné',

                        'description' =>
                            $alerte->description_etat,

                        'localisation' =>
                            $alerte->localisation,

                        'niveau' =>
                            $niveau,

                        'statut' =>
                            $alerte->statut_v2,

                        'statut_label' =>
                            $this->alerteStatutLabel(
                                $alerte->statut_v2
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
             * Ambulancier :
             * les graphiques portent sur SES interventions.
             */
            if ($user->isAmbulancier()) {
                return $this
                    ->graphiquesAmbulancier(
                        $user,
                        $periode
                    );
            }


            /*
             * Admin ou étudiant :
             * graphique basé sur les alertes.
             */
            $query =
                Alerte::query();


            if ($user->isEtudiant()) {
                if (!$user->etudiant) {
                    return response()->json([
                        'success' =>
                            true,

                        'data' => [
                            'type' =>
                                'alertes',

                            'alertes_par_jour' =>
                                $this->emptyDailySeries(
                                    $periode
                                ),

                            'alertes_par_statut' =>
                                $this->emptyAlertStatusSeries(),

                            'periode' =>
                                $periode,
                        ],
                    ]);
                }

                $query =
                    $this->alertesPourEtudiantQuery(
                        $user,
                        $user->etudiant
                    );
            }


            $alertesParJour =
                $this->alertesParJour(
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
                    ->groupBy('statut_v2')
                    ->pluck(
                        'total',
                        'statut_v2'
                    );


            $statutsData =
                collect(
                    $this->alertStatusLabels()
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
                                    $parStatut[$statut]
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
                        $user?->id,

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


        /*
         * Interventions par jour.
         */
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
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');


        $dates =
            collect();

        for (
            $i = $periode - 1;
            $i >= 0;
            $i--
        ) {
            $date =
                now()
                    ->subDays($i)
                    ->format('Y-m-d');

            $dates->push([
                'date' =>
                    $date,

                'total' =>
                    (int) (
                        $parJour[$date]->total
                        ?? 0
                    ),
            ]);
        }


        /*
         * Répartition des interventions.
         */
        $parStatut =
            (clone $query)
                ->select(
                    'statut',
                    DB::raw(
                        'COUNT(*) AS total'
                    )
                )
                ->groupBy('statut')
                ->pluck(
                    'total',
                    'statut'
                );


        $statuts =
            collect([
                'affectee' =>
                    'Affectée',

                'acceptee' =>
                    'Acceptée',

                'en_route' =>
                    'En route',

                'sur_place' =>
                    'Sur place',

                'prise_en_charge' =>
                    'Prise en charge',

                'en_transport' =>
                    'En transport',

                'terminee' =>
                    'Terminée',

                'refusee' =>
                    'Refusée',

                'annulee' =>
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
                                $parStatut[$statut]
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
    | DONNÉES ADMIN
    |--------------------------------------------------------------------------
    */

    public function dashboardData(
        Request $request
    ): JsonResponse {
        $user =
            $request->user();

        if (!$user->isAdmin()) {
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
            $ambulancesDisponibles =
                $this
                    ->ambulancesDispatchablesQuery()
                    ->with([
                        'affectationsService' =>
                            fn ($query) =>
                                $query
                                    ->actives()
                                    ->with('ambulancier')
                                    ->latest('debut_service'),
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
                                    $ambulance->immatriculation,

                                'marque' =>
                                    $ambulance->marque,

                                'modele' =>
                                    $ambulance->modele,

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


            $alertesCritiques =
                $this
                    ->alertesCritiquesQuery()
                    ->with('etudiant')
                    ->latest('date_heure')
                    ->limit(5)
                    ->get()
                    ->map(
                        function (
                            Alerte $alerte
                        ) {
                            $etudiant =
                                $alerte->etudiant;

                            return [
                                'id' =>
                                    $alerte->id,

                                'reference' =>
                                    $alerte->reference,

                                'patient' =>
                                    $etudiant
                                        ? trim(
                                            ($etudiant->prenom ?? '')
                                            .' '
                                            .($etudiant->nom ?? '')
                                        )
                                        : 'Non renseigné',

                                'localisation' =>
                                    $alerte->localisation,

                                'statut' =>
                                    $alerte->statut_v2,

                                'statut_label' =>
                                    $this
                                        ->alerteStatutLabel(
                                            $alerte->statut_v2
                                        ),

                                'niveau' =>
                                    $alerte->niveau_evalue
                                    ?: $alerte->niveau_signale
                                    ?: 'normale',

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
                            User::ambulanciers()
                                ->count(),

                        'ambulanciers_actifs' =>
                            User::ambulanciers()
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
                    $query
                        ->where(
                            'demandeur_user_id',
                            $user->id
                        )
                        ->orWhere(
                            'victime_etudiant_id',
                            $etudiant->id
                        );
                }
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
    | AMBULANCES RÉELLEMENT DISPATCHABLES
    |--------------------------------------------------------------------------
    */

    protected function ambulancesDispatchablesQuery(): Builder
    {
        return Ambulance::query()
            ->disponible()

            /*
             * Le moteur de dispatch a besoin de GPS.
             */
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')

            /*
             * L'ambulance doit avoir une équipe de service.
             */
            ->whereHas(
                'affectationsService',
                fn ($query) =>
                    $query->actives()
            )

            /*
             * Sécurité supplémentaire :
             * aucune intervention active.
             */
            ->whereDoesntHave(
                'interventions',
                fn ($query) =>
                    $query->actives()
            );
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
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');


        $dates =
            collect();

        for (
            $i = $periode - 1;
            $i >= 0;
            $i--
        ) {
            $date =
                now()
                    ->subDays($i)
                    ->format('Y-m-d');

            $dates->push([
                'date' =>
                    $date,

                'total' =>
                    (int) (
                        $grouped[$date]->total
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
                        ->subDays($days)
                        ->format('Y-m-d'),

                'total' =>
                    0,
            ]
        );
    }


    protected function emptyAlertStatusSeries(): Collection
    {
        return collect(
            $this->alertStatusLabels()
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
            $this->alertStatusLabels()[$statut]
            ?? ucfirst(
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
    |
    | Mesure actuellement :
    |
    | affectation -> fin de l'intervention
    |
    | uniquement à partir de données confirmées dans le modèle.
    |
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
            / $interventions->count(),
            1
        );
    }
}
