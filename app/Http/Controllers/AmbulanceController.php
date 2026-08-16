<?php

namespace App\Http\Controllers;

use App\Models\AffectationService;
use App\Models\Ambulance;
use App\Models\AuditLog;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class AmbulanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE DES AMBULANCES
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user =
            $request->user();

        /*
        |--------------------------------------------------------------------------
        | REQUÊTE PRINCIPALE
        |--------------------------------------------------------------------------
        */

        $query =
            Ambulance::query()
                ->with([
                    /*
                     * Compatibilité V1 temporaire.
                     */
                    'chauffeur',

                    /*
                     * Affectation de service active V2.
                     */
                    'affectationsService' => function ($query) {
                        $query
                            ->actives()
                            ->with('ambulancier')
                            ->latest('debut_service');
                    },

                    /*
                     * Quelques interventions récentes.
                     */
                    'interventions' => function ($query) {
                        $query
                            ->with([
                                'alerte',
                                'ambulancier',
                            ])
                            ->latest('affectee_at')
                            ->limit(5);
                    },
                ]);

        /*
        |--------------------------------------------------------------------------
        | VISIBILITÉ
        |--------------------------------------------------------------------------
        */

        if ($user->isAmbulancier()) {
            $query->whereHas(
                'affectationsService',
                function ($query) use ($user) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );

        } elseif (!$user->isAdmin()) {
            abort(
                403,
                'Vous n’avez pas accès à la gestion des ambulances.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTRES V2
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut_technique')) {
            $query->where(
                'statut_technique',
                $request->input(
                    'statut_technique'
                )
            );
        }

        if ($request->filled('statut_disponibilite')) {
            $query->where(
                'statut_disponibilite',
                $request->input(
                    'statut_disponibilite'
                )
            );
        }

        /*
         * Compatibilité V1 temporaire.
         */
        if ($request->filled('statut')) {
            $query->where(
                'statut',
                $request->input(
                    'statut'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | RECHERCHE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search =
                trim(
                    (string) $request->input(
                        'search'
                    )
                );

            if ($search !== '') {
                $query->where(
                    function ($query) use ($search) {
                        $query
                            ->where(
                                'immatriculation',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'marque',
                                'ILIKE',
                                '%' . $search . '%'
                            )
                            ->orWhere(
                                'modele',
                                'ILIKE',
                                '%' . $search . '%'
                            );
                    }
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | MAINTENANCE À VENIR
        |--------------------------------------------------------------------------
        */

        if (
            $request->boolean(
                'maintenance_requise'
            )
        ) {
            $query->maintenanceRequise();
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $ambulances =
            $query
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | REQUÊTE DE BASE POUR LES STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $statsQuery =
            Ambulance::query();

        if ($user->isAmbulancier()) {
            $statsQuery->whereHas(
                'affectationsService',
                function ($query) use ($user) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES V2
        |--------------------------------------------------------------------------
        */

        $stats = [
            'total' =>
                (clone $statsQuery)
                    ->count(),

            'operationnelles' =>
                (clone $statsQuery)
                    ->where(
                        'statut_technique',
                        'operationnelle'
                    )
                    ->count(),

            'disponibles' =>
                (clone $statsQuery)
                    ->disponible()
                    ->count(),

            'en_intervention' =>
                (clone $statsQuery)
                    ->where(
                        'statut_disponibilite',
                        'en_intervention'
                    )
                    ->count(),

            'indisponibles' =>
                (clone $statsQuery)
                    ->where(
                        'statut_disponibilite',
                        'indisponible'
                    )
                    ->count(),

            'maintenance' =>
                (clone $statsQuery)
                    ->where(
                        'statut_technique',
                        'maintenance'
                    )
                    ->count(),

            'hors_service' =>
                (clone $statsQuery)
                    ->where(
                        'statut_technique',
                        'hors_service'
                    )
                    ->count(),

            'maintenance_requise' =>
                (clone $statsQuery)
                    ->maintenanceRequise()
                    ->count(),
        ];

        return view(
            'ambulances.index',
            compact(
                'ambulances',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBULANCES DISPONIBLES
    |--------------------------------------------------------------------------
    */

    public function disponibles(Request $request)
    {
        $user =
            $request->user();

        if (
            !$user->isAdmin()
            && !$user->isAmbulancier()
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Accès non autorisé.',
            ], 403);
        }

        $ambulances =
            Ambulance::query()
                ->disponible()
                ->with([
                    'affectationsService' => function ($query) {
                        $query
                            ->with('ambulancier')
                            ->actives()
                            ->latest('debut_service');
                    },
                ])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderBy('immatriculation')
                ->get();

        return response()->json([
            'success' =>
                true,

            'data' =>
                $ambulances,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $user =
            $request->user();

        if (!$user->isAdmin()) {
            abort(
                403,
                'Seul un administrateur peut créer une ambulance.'
            );
        }

        /*
         * chauffeur_id est encore affichable pour compatibilité V1,
         * mais la vraie affectation métier V2 passe par AffectationService.
         */
        $chauffeurs =
            User::query()
                ->where(
                    'role',
                    'ambulancier'
                )
                ->where(
                    'is_active',
                    true
                )
                ->orderBy('name')
                ->get();

        return view(
            'ambulances.create',
            compact(
                'chauffeurs'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CRÉER UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $user =
            $request->user();

        if (!$user->isAdmin()) {
            return $this->errorResponse(
                $request,
                'Seul un administrateur peut créer une ambulance.',
                403
            );
        }

        $validator =
            Validator::make(
                $request->all(),
                [
                    'immatriculation' => [
                        'required',
                        'string',
                        'max:30',
                        'unique:ambulances,immatriculation',
                    ],

                    'marque' => [
                        'required',
                        'string',
                        'max:100',
                    ],

                    'modele' => [
                        'required',
                        'string',
                        'max:100',
                    ],

                    'annee_fabrication' => [
                        'nullable',
                        'integer',
                        'min:1900',
                        'max:' . now()->year,
                    ],

                    'kilometrage' => [
                        'nullable',
                        'integer',
                        'min:0',
                    ],

                    'capacite' => [
                        'nullable',
                        'integer',
                        'min:1',
                        'max:50',
                    ],

                    /*
                     * Compatibilité V1.
                     */
                    'equipements' => [
                        'nullable',
                        'array',
                    ],

                    'chauffeur_id' => [
                        'nullable',
                        'integer',
                        'exists:users,id',
                    ],

                    /*
                     * V2.
                     */
                    'statut_technique' => [
                        'nullable',
                        Rule::in(
                            Ambulance::STATUTS_TECHNIQUES
                        ),
                    ],

                    'statut_disponibilite' => [
                        'nullable',
                        Rule::in(
                            Ambulance::STATUTS_DISPONIBILITE
                        ),
                    ],

                    'derniere_maintenance' => [
                        'nullable',
                        'date',
                    ],

                    'prochaine_maintenance' => [
                        'nullable',
                        'date',
                        'after_or_equal:derniere_maintenance',
                    ],

                    'latitude' => [
                        'nullable',
                        'numeric',
                        'between:-90,90',
                    ],

                    'longitude' => [
                        'nullable',
                        'numeric',
                        'between:-180,180',
                    ],
                ]
            );

        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator->errors()
            );
        }

        try {
            $validated =
                $validator->validated();

            /*
             * Vérifier chauffeur V1.
             */
            if (
                !empty(
                    $validated['chauffeur_id']
                )
            ) {
                $chauffeur =
                    User::find(
                        $validated['chauffeur_id']
                    );

                if (
                    !$chauffeur
                    || !$chauffeur->isAmbulancier()
                    || !$chauffeur->is_active
                ) {
                    return $this->errorResponse(
                        $request,
                        'Le chauffeur sélectionné doit être un ambulancier actif.',
                        422,
                        'chauffeur_id'
                    );
                }
            }

            $ambulance =
                DB::transaction(
                    function () use (
                        $validated
                    ) {
                        /*
                         * Valeurs V2 par défaut.
                         */
                        $statutTechnique =
                            $validated[
                                'statut_technique'
                            ]
                            ?? 'operationnelle';

                        $statutDisponibilite =
                            $validated[
                                'statut_disponibilite'
                            ]
                            ?? 'disponible';

                        /*
                         * Une ambulance non opérationnelle
                         * ne doit jamais être disponible.
                         */
                        if (
                            $statutTechnique
                            !== 'operationnelle'
                        ) {
                            $statutDisponibilite =
                                'indisponible';
                        }

                        $ambulance =
                            Ambulance::create([
                                'immatriculation' =>
                                    strtoupper(
                                        trim(
                                            $validated[
                                                'immatriculation'
                                            ]
                                        )
                                    ),

                                'marque' =>
                                    trim(
                                        $validated[
                                            'marque'
                                        ]
                                    ),

                                'modele' =>
                                    trim(
                                        $validated[
                                            'modele'
                                        ]
                                    ),

                                'annee_fabrication' =>
                                    $validated[
                                        'annee_fabrication'
                                    ]
                                    ?? null,

                                'kilometrage' =>
                                    $validated[
                                        'kilometrage'
                                    ]
                                    ?? 0,

                                'capacite' =>
                                    $validated[
                                        'capacite'
                                    ]
                                    ?? 6,

                                'equipements' =>
                                    $validated[
                                        'equipements'
                                    ]
                                    ?? null,

                                /*
                                 * Compatibilité V1.
                                 */
                                'chauffeur_id' =>
                                    $validated[
                                        'chauffeur_id'
                                    ]
                                    ?? null,

                                /*
                                 * V2.
                                 */
                                'statut_technique' =>
                                    $statutTechnique,

                                'statut_disponibilite' =>
                                    $statutDisponibilite,

                                /*
                                 * Synchronisation V1.
                                 */
                                'statut' =>
                                    $this
                                        ->convertirStatutV2VersV1(
                                            $statutTechnique,
                                            $statutDisponibilite
                                        ),

                                'derniere_maintenance' =>
                                    $validated[
                                        'derniere_maintenance'
                                    ]
                                    ?? null,

                                'prochaine_maintenance' =>
                                    $validated[
                                        'prochaine_maintenance'
                                    ]
                                    ?? null,

                                'latitude' =>
                                    $validated[
                                        'latitude'
                                    ]
                                    ?? null,

                                'longitude' =>
                                    $validated[
                                        'longitude'
                                    ]
                                    ?? null,

                                'position_updated_at' =>
                                    isset(
                                        $validated['latitude'],
                                        $validated['longitude']
                                    )
                                        ? now()
                                        : null,
                            ]);

                        /*
                         * Audit V2.
                         */
                        AuditLog::enregistrer(
                            action:
                                'ambulance_creation',

                            entityType:
                                'ambulance',

                            entityId:
                                $ambulance->id,

                            oldValues:
                                null,

                            newValues: [
                                'immatriculation' =>
                                    $ambulance
                                        ->immatriculation,

                                'marque' =>
                                    $ambulance
                                        ->marque,

                                'modele' =>
                                    $ambulance
                                        ->modele,

                                'annee_fabrication' =>
                                    $ambulance
                                        ->annee_fabrication,

                                'kilometrage' =>
                                    $ambulance
                                        ->kilometrage,

                                'capacite' =>
                                    $ambulance
                                        ->capacite,

                                'statut' =>
                                    $ambulance
                                        ->statut,

                                'statut_technique' =>
                                    $ambulance
                                        ->statut_technique,

                                'statut_disponibilite' =>
                                    $ambulance
                                        ->statut_disponibilite,

                                'chauffeur_id' =>
                                    $ambulance
                                        ->chauffeur_id,

                                'latitude' =>
                                    $ambulance
                                        ->latitude,

                                'longitude' =>
                                    $ambulance
                                        ->longitude,
                            ]
                        );

                        return $ambulance;
                    },
                    attempts: 3
                );

            if (
                $request->expectsJson()
                || $request->is('api/*')
            ) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Ambulance créée avec succès.',

                    'data' =>
                        $ambulance,
                ], 201);
            }

            return redirect()
                ->route(
                    'ambulances.index'
                )
                ->with(
                    'success',
                    'Ambulance '
                    . $ambulance->immatriculation
                    . ' créée avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Création ambulance impossible',
                [
                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->errorResponse(
                $request,
                'Erreur lors de la création de l’ambulance : '
                . $e->getMessage(),
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $user =
            request()->user();

        $query =
            Ambulance::query()
                ->with([
                    /*
                     * Compatibilité V1.
                     */
                    'chauffeur',

                    /*
                     * Équipements normalisés V2.
                     */
                    'equipementsV2',

                    /*
                     * Affectations de service.
                     */
                    'affectationsService' => function ($query) {
                        $query
                            ->with(
                                'ambulancier'
                            )
                            ->latest(
                                'debut_service'
                            );
                    },

                    /*
                     * Interventions récentes.
                     */
                    'interventions' => function ($query) {
                        $query
                            ->with([
                                'alerte',
                                'ambulancier',
                            ])
                            ->latest(
                                'affectee_at'
                            )
                            ->latest(
                                'id'
                            )
                            ->limit(10);
                    },
                ]);

        /*
        |--------------------------------------------------------------------------
        | VISIBILITÉ
        |--------------------------------------------------------------------------
        */

        if ($user->isAmbulancier()) {
            $query->whereHas(
                'affectationsService',
                function ($query) use ($user) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );

        } elseif (!$user->isAdmin()) {
            abort(
                403,
                'Vous n’avez pas accès à cette ambulance.'
            );
        }

        $ambulance =
            $query->findOrFail(
                $id
            );

        return view(
            'ambulances.show',
            compact(
                'ambulance'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE D'ÉDITION
    |--------------------------------------------------------------------------
    */

    public function edit(
        Request $request,
        $id
    ) {
        if (!$request->user()->isAdmin()) {
            abort(
                403,
                'Seul un administrateur peut modifier une ambulance.'
            );
        }

        $ambulance =
            Ambulance::query()
                ->with([
                    'chauffeur',
                    'affectationsService.ambulancier',
                ])
                ->findOrFail(
                    $id
                );

        $chauffeurs =
            User::query()
                ->where(
                    'role',
                    'ambulancier'
                )
                ->where(
                    'is_active',
                    true
                )
                ->orderBy('name')
                ->get();

        return view(
            'ambulances.edit',
            compact(
                'ambulance',
                'chauffeurs'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | METTRE À JOUR UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $user =
            $request->user();

        if (!$user->isAdmin()) {
            return $this->errorResponse(
                $request,
                'Seul un administrateur peut modifier une ambulance.',
                403
            );
        }

        $ambulance =
            Ambulance::findOrFail(
                $id
            );

        $validator =
            Validator::make(
                $request->all(),
                [
                    'immatriculation' => [
                        'sometimes',
                        'required',
                        'string',
                        'max:30',

                        Rule::unique(
                            'ambulances',
                            'immatriculation'
                        )->ignore(
                            $ambulance->id
                        ),
                    ],

                    'marque' => [
                        'sometimes',
                        'required',
                        'string',
                        'max:100',
                    ],

                    'modele' => [
                        'sometimes',
                        'required',
                        'string',
                        'max:100',
                    ],

                    'annee_fabrication' => [
                        'nullable',
                        'integer',
                        'min:1900',
                        'max:' . now()->year,
                    ],

                    'kilometrage' => [
                        'nullable',
                        'integer',
                        'min:0',
                    ],

                    'capacite' => [
                        'nullable',
                        'integer',
                        'min:1',
                        'max:50',
                    ],

                    'equipements' => [
                        'nullable',
                        'array',
                    ],

                    /*
                     * Compatibilité V1.
                     */
                    'chauffeur_id' => [
                        'nullable',
                        'integer',
                        'exists:users,id',
                    ],

                    /*
                     * V2.
                     */
                    'statut_technique' => [
                        'sometimes',
                        Rule::in(
                            Ambulance::STATUTS_TECHNIQUES
                        ),
                    ],

                    'statut_disponibilite' => [
                        'sometimes',
                        Rule::in(
                            Ambulance::STATUTS_DISPONIBILITE
                        ),
                    ],

                    'derniere_maintenance' => [
                        'nullable',
                        'date',
                    ],

                    'prochaine_maintenance' => [
                        'nullable',
                        'date',
                    ],

                    'latitude' => [
                        'nullable',
                        'numeric',
                        'between:-90,90',
                    ],

                    'longitude' => [
                        'nullable',
                        'numeric',
                        'between:-180,180',
                    ],
                ]
            );

        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator->errors()
            );
        }

        try {
            $validated =
                $validator->validated();

            /*
             * Chauffeur V1.
             */
            if (
                array_key_exists(
                    'chauffeur_id',
                    $validated
                )
                && $validated['chauffeur_id']
            ) {
                $chauffeur =
                    User::find(
                        $validated['chauffeur_id']
                    );

                if (
                    !$chauffeur
                    || !$chauffeur->isAmbulancier()
                    || !$chauffeur->is_active
                ) {
                    return $this->errorResponse(
                        $request,
                        'Le chauffeur sélectionné doit être un ambulancier actif.',
                        422,
                        'chauffeur_id'
                    );
                }
            }

            $ancienEtat =
                $ambulance->only([
                    'immatriculation',
                    'marque',
                    'modele',
                    'statut',
                    'statut_technique',
                    'statut_disponibilite',
                    'chauffeur_id',
                    'kilometrage',
                    'capacite',
                    'latitude',
                    'longitude',
                ]);

            $ambulance =
                DB::transaction(
                    function () use (
                        $ambulance,
                        $validated,
                        $ancienEtat
                    ) {
                        $ambulance =
                            Ambulance::query()
                                ->lockForUpdate()
                                ->findOrFail(
                                    $ambulance->id
                                );

                        /*
                         * Une ambulance en intervention ne peut
                         * pas être rendue artificiellement
                         * disponible.
                         */
                        $interventionActive =
                            $ambulance
                                ->interventions()
                                ->actives()
                                ->exists();

                        $statutTechnique =
                            $validated[
                                'statut_technique'
                            ]
                            ?? $ambulance
                                ->statut_technique;

                        $statutDisponibilite =
                            $validated[
                                'statut_disponibilite'
                            ]
                            ?? $ambulance
                                ->statut_disponibilite;

                        if (
                            $statutTechnique
                            !== 'operationnelle'
                        ) {
                            $statutDisponibilite =
                                'indisponible';
                        }

                        if ($interventionActive) {
                            $statutDisponibilite =
                                'en_intervention';
                        }

                        $data =
                            $validated;

                        $data[
                            'statut_technique'
                        ] =
                            $statutTechnique;

                        $data[
                            'statut_disponibilite'
                        ] =
                            $statutDisponibilite;

                        /*
                         * Synchronisation V1.
                         */
                        $data['statut'] =
                            $this
                                ->convertirStatutV2VersV1(
                                    $statutTechnique,
                                    $statutDisponibilite
                                );

                        if (
                            isset(
                                $validated['immatriculation']
                            )
                        ) {
                            $data[
                                'immatriculation'
                            ] =
                                strtoupper(
                                    trim(
                                        $validated[
                                            'immatriculation'
                                        ]
                                    )
                                );
                        }

                        if (
                            array_key_exists(
                                'latitude',
                                $validated
                            )
                            ||
                            array_key_exists(
                                'longitude',
                                $validated
                            )
                        ) {
                            $latitude =
                                $data['latitude']
                                ?? $ambulance->latitude;

                            $longitude =
                                $data['longitude']
                                ?? $ambulance->longitude;

                            if (
                                $latitude !== null
                                &&
                                $longitude !== null
                            ) {
                                $data[
                                    'position_updated_at'
                                ] =
                                    now();
                            }
                        }

                        $ambulance->update(
                            $data
                        );

                        $nouvelEtat =
                            $ambulance
                                ->fresh()
                                ->only([
                                    'immatriculation',
                                    'marque',
                                    'modele',
                                    'statut',
                                    'statut_technique',
                                    'statut_disponibilite',
                                    'chauffeur_id',
                                    'kilometrage',
                                    'capacite',
                                    'latitude',
                                    'longitude',
                                ]);

                        /*
                         * Audit V2.
                         */
                        AuditLog::enregistrer(
                            action:
                                'ambulance_modification',

                            entityType:
                                'ambulance',

                            entityId:
                                $ambulance->id,

                            oldValues:
                                $ancienEtat,

                            newValues:
                                $nouvelEtat
                        );

                        return $ambulance
                            ->refresh();
                    },
                    attempts: 3
                );

            if (
                $request->expectsJson()
                || $request->is('api/*')
            ) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Ambulance mise à jour avec succès.',

                    'data' =>
                        $ambulance,
                ]);
            }

            return redirect()
                ->route(
                    'ambulances.index'
                )
                ->with(
                    'success',
                    'Ambulance '
                    . $ambulance->immatriculation
                    . ' mise à jour avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Mise à jour ambulance impossible',
                [
                    'ambulance_id' =>
                        $ambulance->id,

                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->errorResponse(
                $request,
                'Erreur lors de la mise à jour : '
                . $e->getMessage(),
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | METTRE À JOUR L'ÉTAT D'UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function updateStatut(
        Request $request,
        $id
    ) {
        $user =
            $request->user();

        if (!$user->isAdmin()) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Seul un administrateur peut modifier l’état d’une ambulance.',
            ], 403);
        }

        $ambulance =
            Ambulance::find(
                $id
            );

        if (!$ambulance) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Ambulance non trouvée.',
            ], 404);
        }

        /*
         * Compatibilité temporaire avec
         * l'ancien paramètre statut.
         */
        $validator =
            Validator::make(
                $request->all(),
                [
                    'statut_technique' => [
                        'nullable',
                        Rule::in(
                            Ambulance::STATUTS_TECHNIQUES
                        ),
                    ],

                    'statut_disponibilite' => [
                        'nullable',
                        Rule::in(
                            Ambulance::STATUTS_DISPONIBILITE
                        ),
                    ],

                    'statut' => [
                        'nullable',
                        Rule::in([
                            'disponible',
                            'en_service',
                            'hors_service',
                            'en_maintenance',
                        ]),
                    ],
                ]
            );

        if ($validator->fails()) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Validation échouée.',

                'errors' =>
                    $validator->errors(),
            ], 422);
        }

        if (
            !$request->filled('statut_technique')
            && !$request->filled(
                'statut_disponibilite'
            )
            && !$request->filled('statut')
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Aucun statut à modifier.',
            ], 422);
        }

        try {
            $ambulance =
                DB::transaction(
                    function () use (
                        $ambulance,
                        $request
                    ) {
                        $ambulance =
                            Ambulance::query()
                                ->lockForUpdate()
                                ->findOrFail(
                                    $ambulance->id
                                );

                        $ancienEtat = [
                            'statut' =>
                                $ambulance->statut,

                            'statut_technique' =>
                                $ambulance
                                    ->statut_technique,

                            'statut_disponibilite' =>
                                $ambulance
                                    ->statut_disponibilite,
                        ];

                        $statutTechnique =
                            $request->input(
                                'statut_technique',
                                $ambulance
                                    ->statut_technique
                            );

                        $statutDisponibilite =
                            $request->input(
                                'statut_disponibilite',
                                $ambulance
                                    ->statut_disponibilite
                            );

                        /*
                         * Compatibilité V1.
                         */
                        if (
                            $request->filled('statut')
                            &&
                            !$request->filled(
                                'statut_technique'
                            )
                            &&
                            !$request->filled(
                                'statut_disponibilite'
                            )
                        ) {
                            [
                                $statutTechnique,
                                $statutDisponibilite
                            ] =
                                $this
                                    ->convertirStatutV1VersV2(
                                        $request->statut
                                    );
                        }

                        /*
                         * Une ambulance non opérationnelle
                         * ne peut pas être disponible.
                         */
                        if (
                            $statutTechnique
                            !== 'operationnelle'
                        ) {
                            $statutDisponibilite =
                                'indisponible';
                        }

                        /*
                         * Intervention active.
                         */
                        if (
                            $ambulance
                                ->interventions()
                                ->actives()
                                ->exists()
                        ) {
                            if (
                                $statutTechnique
                                !== 'operationnelle'
                            ) {
                                throw new RuntimeException(
                                    'Impossible de mettre cette ambulance en maintenance ou hors service pendant une intervention active.'
                                );
                            }

                            $statutDisponibilite =
                                'en_intervention';
                        }

                        $ambulance->update([
                            'statut_technique' =>
                                $statutTechnique,

                            'statut_disponibilite' =>
                                $statutDisponibilite,

                            /*
                             * Compatibilité V1.
                             */
                            'statut' =>
                                $this
                                    ->convertirStatutV2VersV1(
                                        $statutTechnique,
                                        $statutDisponibilite
                                    ),
                        ]);

                        $nouvelEtat = [
                            'statut' =>
                                $ambulance->statut,

                            'statut_technique' =>
                                $ambulance
                                    ->statut_technique,

                            'statut_disponibilite' =>
                                $ambulance
                                    ->statut_disponibilite,
                        ];

                        /*
                         * Audit V2.
                         */
                        AuditLog::enregistrer(
                            action:
                                'ambulance_statut_modification',

                            entityType:
                                'ambulance',

                            entityId:
                                $ambulance->id,

                            oldValues:
                                $ancienEtat,

                            newValues:
                                $nouvelEtat
                        );

                        return $ambulance
                            ->refresh();
                    },
                    attempts: 3
                );

            return response()->json([
                'success' =>
                    true,

                'message' =>
                    'État de l’ambulance mis à jour avec succès.',

                'data' =>
                    $ambulance,
            ]);

        } catch (Throwable $e) {
            Log::warning(
                'Modification état ambulance impossible',
                [
                    'ambulance_id' =>
                        $ambulance->id,

                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return response()->json([
                'success' =>
                    false,

                'message' =>
                    $e->getMessage(),
            ], 422);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        $id
    ) {
        $user =
            $request->user();

        if (!$user->isAdmin()) {
            return $this->errorResponse(
                $request,
                'Seul un administrateur peut supprimer une ambulance.',
                403
            );
        }

        $ambulance =
            Ambulance::findOrFail(
                $id
            );

        try {
            /*
             * Une ambulance engagée ne doit jamais
             * être supprimée.
             */
            if (
                $ambulance
                    ->interventions()
                    ->actives()
                    ->exists()
            ) {
                throw new RuntimeException(
                    'Impossible de supprimer une ambulance ayant une intervention active.'
                );
            }

            /*
             * Vérifier une affectation de service active.
             */
            if (
                $ambulance
                    ->affectationsService()
                    ->actives()
                    ->exists()
            ) {
                throw new RuntimeException(
                    'Impossible de supprimer une ambulance ayant une affectation de service active.'
                );
            }

            $immatriculation =
                $ambulance->immatriculation;

            $ambulanceId =
                $ambulance->id;

            /*
             * État conservé pour le journal avant suppression.
             */
            $ancienEtat =
                $ambulance->only([
                    'immatriculation',
                    'marque',
                    'modele',
                    'statut',
                    'statut_technique',
                    'statut_disponibilite',
                    'chauffeur_id',
                    'annee_fabrication',
                    'kilometrage',
                    'capacite',
                    'latitude',
                    'longitude',
                ]);

            DB::transaction(
                function () use (
                    $ambulance,
                    $ambulanceId,
                    $ancienEtat
                ) {
                    /*
                     * Audit avant suppression physique.
                     *
                     * L'entrée AuditLog reste dans la même
                     * transaction : si l'une des deux opérations
                     * échoue, tout est annulé.
                     */
                    AuditLog::enregistrer(
                        action:
                            'ambulance_suppression',

                        entityType:
                            'ambulance',

                        entityId:
                            $ambulanceId,

                        oldValues:
                            $ancienEtat,

                        newValues:
                            null
                    );

                    $ambulance->delete();
                },
                attempts: 3
            );

            if (
                $request->expectsJson()
                || $request->is('api/*')
            ) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Ambulance supprimée avec succès.',
                ]);
            }

            return redirect()
                ->route(
                    'ambulances.index'
                )
                ->with(
                    'success',
                    'Ambulance '
                    . $immatriculation
                    . ' supprimée avec succès.'
                );

        } catch (Throwable $e) {
            Log::warning(
                'Suppression ambulance impossible',
                [
                    'ambulance_id' =>
                        $ambulance->id,

                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->errorResponse(
                $request,
                $e->getMessage(),
                422
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    public function statistiques(
        Request $request
    ) {
        $user =
            $request->user();

        if (
            !$user->isAdmin()
            && !$user->isAmbulancier()
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Accès non autorisé.',
            ], 403);
        }

        $query =
            Ambulance::query();

        /*
         * Un ambulancier voit seulement les véhicules
         * liés à ses affectations.
         */
        if ($user->isAmbulancier()) {
            $query->whereHas(
                'affectationsService',
                function ($query) use ($user) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );
        }

        $stats = [
            'total' =>
                (clone $query)
                    ->count(),

            'operationnelles' =>
                (clone $query)
                    ->where(
                        'statut_technique',
                        'operationnelle'
                    )
                    ->count(),

            'maintenance' =>
                (clone $query)
                    ->where(
                        'statut_technique',
                        'maintenance'
                    )
                    ->count(),

            'hors_service' =>
                (clone $query)
                    ->where(
                        'statut_technique',
                        'hors_service'
                    )
                    ->count(),

            'disponibles' =>
                (clone $query)
                    ->disponible()
                    ->count(),

            'en_intervention' =>
                (clone $query)
                    ->where(
                        'statut_disponibilite',
                        'en_intervention'
                    )
                    ->count(),

            'indisponibles' =>
                (clone $query)
                    ->where(
                        'statut_disponibilite',
                        'indisponible'
                    )
                    ->count(),

            'maintenance_requise' =>
                (clone $query)
                    ->maintenanceRequise()
                    ->count(),

            /*
             * Répartition V2.
             */
            'par_statut_technique' =>
                (clone $query)
                    ->select(
                        'statut_technique',
                        DB::raw(
                            'COUNT(*) AS total'
                        )
                    )
                    ->groupBy(
                        'statut_technique'
                    )
                    ->get(),

            'par_statut_disponibilite' =>
                (clone $query)
                    ->select(
                        'statut_disponibilite',
                        DB::raw(
                            'COUNT(*) AS total'
                        )
                    )
                    ->groupBy(
                        'statut_disponibilite'
                    )
                    ->get(),
        ];

        return response()->json([
            'success' =>
                true,

            'data' =>
                $stats,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS — AUTORISATION
    |--------------------------------------------------------------------------
    */

    private function autoriserVoirAmbulance(
        User $user,
        Ambulance $ambulance
    ): void {
        if ($user->isAdmin()) {
            return;
        }

        if ($user->isAmbulancier()) {
            $autorise =
                $ambulance
                    ->affectationsService()
                    ->where(
                        'ambulancier_user_id',
                        $user->id
                    )
                    ->exists();

            if ($autorise) {
                return;
            }
        }

        abort(
            403,
            'Vous n’avez pas accès à cette ambulance.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS — COMPATIBILITÉ V1 / V2
    |--------------------------------------------------------------------------
    */

    private function convertirStatutV2VersV1(
        string $statutTechnique,
        string $statutDisponibilite
    ): string {
        /*
         * Technique prioritaire.
         */
        if (
            $statutTechnique
            === 'maintenance'
        ) {
            return 'en_maintenance';
        }

        if (
            $statutTechnique
            === 'hors_service'
        ) {
            return 'hors_service';
        }

        /*
         * Disponibilité.
         */
        return match (
            $statutDisponibilite
        ) {
            'disponible' =>
                'disponible',

            'en_intervention' =>
                'en_service',

            'indisponible' =>
                'hors_service',

            default =>
                'hors_service',
        };
    }

    private function convertirStatutV1VersV2(
        string $statut
    ): array {
        return match ($statut) {
            'disponible' => [
                'operationnelle',
                'disponible',
            ],

            'en_service' => [
                'operationnelle',
                'en_intervention',
            ],

            'en_maintenance' => [
                'maintenance',
                'indisponible',
            ],

            'hors_service' => [
                'hors_service',
                'indisponible',
            ],

            default => [
                'operationnelle',
                'indisponible',
            ],
        };
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS — RÉPONSES
    |--------------------------------------------------------------------------
    */

    private function errorResponse(
        Request $request,
        string $message,
        int $status = 422,
        ?string $field = null
    ) {
        if (
            $request->expectsJson()
            || $request->is('api/*')
        ) {
            $response = [
                'success' =>
                    false,

                'message' =>
                    $message,
            ];

            if ($field) {
                $response['errors'] = [
                    $field => [
                        $message,
                    ],
                ];
            }

            return response()->json(
                $response,
                $status
            );
        }

        if ($field) {
            return back()
                ->withErrors([
                    $field =>
                        $message,
                ])
                ->withInput();
        }

        return back()
            ->withErrors([
                'error' =>
                    $message,
            ])
            ->withInput();
    }

    private function validationErrorResponse(
        Request $request,
        $errors
    ) {
        if (
            $request->expectsJson()
            || $request->is('api/*')
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Validation échouée.',

                'errors' =>
                    $errors,
            ], 422);
        }

        return back()
            ->withErrors(
                $errors
            )
            ->withInput();
    }
}