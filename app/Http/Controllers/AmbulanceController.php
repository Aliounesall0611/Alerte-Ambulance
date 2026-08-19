<?php

namespace App\Http\Controllers;

use App\Models\Ambulance;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Http\Resources\AmbulanceResource;
use RuntimeException;
use Throwable;

class AmbulanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user =
            $request->user();

        $query =
            Ambulance::query();

        /*
        |--------------------------------------------------------------------------
        | VISIBILITÉ
        |--------------------------------------------------------------------------
        */

        $this->appliquerVisibilite(
            $query,
            $user
        );

        /*
        |--------------------------------------------------------------------------
        | RELATIONS SELON LE RÔLE
        |--------------------------------------------------------------------------
        */

        if ($user->isAdmin()) {
            $query->with([
                'chauffeur',

                'affectationsService' => function ($query) {
                    $query
                        ->actives()
                        ->with('ambulancier')
                        ->latest('debut_service');
                },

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

        } else {
            /*
             * Ambulancier :
             * seulement sa garde et ses interventions.
             */
            $query->with([
                'chauffeur',

                'affectationsService' => function ($query) use ($user) {
                    $query
                        ->actives()
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        )
                        ->with('ambulancier')
                        ->latest('debut_service');
                },

                'interventions' => function ($query) use ($user) {
                    $query
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        )
                        ->with([
                            'alerte',
                            'ambulancier',
                        ])
                        ->latest('affectee_at')
                        ->limit(5);
                },
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTRES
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

        if ($request->filled('statut')) {
            $query->where(
                'statut',
                $request->input(
                    'statut'
                )
            );
        }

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
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $statsQuery =
            Ambulance::query();

        $this->appliquerVisibilite(
            $statsQuery,
            $user
        );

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

        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        */

        if ($this->veutJson($request)) {
            return response()->json([
                'success' => true,

                'data' => [
                    'ambulances' =>
                        $ambulances,

                    'stats' =>
                        $stats,
                ],
            ]);
        }

        if (
    $request->expectsJson()
    ||
    $request->is(
        'api/*'
    )
) {
    return response()->json([
        'success' =>
            true,

        'data' => [
            'ambulances' =>
                AmbulanceResource::collection(
                    $ambulances
                        ->getCollection()
                )->resolve(
                    $request
                ),

            'pagination' => [
                'current_page' =>
                    $ambulances
                        ->currentPage(),

                'last_page' =>
                    $ambulances
                        ->lastPage(),

                'per_page' =>
                    $ambulances
                        ->perPage(),

                'total' =>
                    $ambulances
                        ->total(),
            ],

            'stats' =>
                $stats,
        ],
    ]);
}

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
    | DISPONIBLES
    |--------------------------------------------------------------------------
    */

    public function disponibles(Request $request)
    {
        $user =
            $request->user();

        if (
            !$user->isAdmin()
            &&
            !$user->isAmbulancier()
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Accès non autorisé.',
            ], 403);
        }

        $query =
            Ambulance::query()
                ->disponible()
                ->whereNotNull('latitude')
                ->whereNotNull('longitude');

        /*
         * Ambulancier :
         * uniquement son ambulance de garde active.
         */
        if ($user->isAmbulancier()) {
            $query->whereHas(
                'affectationsService',
                function ($query) use ($user) {
                    $query
                        ->actives()
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        );
                }
            );

            $query->with([
                'affectationsService' => function ($query) use ($user) {
                    $query
                        ->actives()
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        )
                        ->with('ambulancier')
                        ->latest('debut_service');
                },
            ]);

        } else {
            $query->with([
                'affectationsService' => function ($query) {
                    $query
                        ->actives()
                        ->with('ambulancier')
                        ->latest('debut_service');
                },
            ]);
        }

        $ambulances =
            $query
                ->orderBy('immatriculation')
                ->get();

        return response()->json([
            'success' =>
                true,

            'data' =>
    AmbulanceResource::collection(
        $ambulances
    )->resolve(
        $request
    ),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            abort(
                403,
                'Seul un administrateur peut créer une ambulance.'
            );
        }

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
    | STORE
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

                    'equipements' => [
                        'nullable',
                        'array',
                        'max:100',
                    ],

                    'chauffeur_id' => [
                        'nullable',
                        'integer',
                        'exists:users,id',
                    ],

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
                    ||
                    !$chauffeur->isAmbulancier()
                    ||
                    !$chauffeur->is_active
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
                    function () use ($validated) {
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

                                'chauffeur_id' =>
                                    $validated[
                                        'chauffeur_id'
                                    ]
                                    ?? null,

                                'statut_technique' =>
                                    $statutTechnique,

                                'statut_disponibilite' =>
                                    $statutDisponibilite,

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

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Ambulance créée avec succès.',

                    'data' =>
    (new AmbulanceResource(
        $ambulance
    ))->resolve(
        $request
    ),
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
                'Impossible de créer l’ambulance pour le moment.',
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        $id
    ) {
        $user =
            $request->user();

        $query =
            Ambulance::query();

        $this->appliquerVisibilite(
            $query,
            $user
        );

        $ambulance =
            $query->findOrFail(
                $id
            );

        if ($user->isAdmin()) {
            $ambulance->load([
                'chauffeur',
                'equipementsV2',

                'affectationsService' => function ($query) {
                    $query
                        ->with('ambulancier')
                        ->latest('debut_service');
                },

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'alerte',
                            'ambulancier',
                        ])
                        ->latest('affectee_at')
                        ->latest('id')
                        ->limit(10);
                },
            ]);

        } else {
            $ambulance->load([
                'chauffeur',
                'equipementsV2',

                'affectationsService' => function ($query) use ($user) {
                    $query
                        ->actives()
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        )
                        ->with('ambulancier')
                        ->latest('debut_service');
                },

                'interventions' => function ($query) use ($user) {
                    $query
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        )
                        ->with([
                            'alerte',
                            'ambulancier',
                        ])
                        ->latest('affectee_at')
                        ->latest('id')
                        ->limit(10);
                },
            ]);
        }

        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    true,

                'data' =>
                    $ambulance,
            ]);
        }

        $request =
    request();

if (
    $request->expectsJson()
    ||
    $request->is(
        'api/*'
    )
) {
    return response()->json([
        'success' =>
            true,

        'data' =>
            (new AmbulanceResource(
                $ambulance
            ))->resolve(
                $request
            ),
    ]);
}

        return view(
            'ambulances.show',
            compact(
                'ambulance'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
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
    | UPDATE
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
                        'max:100',
                    ],

                    'chauffeur_id' => [
                        'nullable',
                        'integer',
                        'exists:users,id',
                    ],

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

            if (
                array_key_exists(
                    'chauffeur_id',
                    $validated
                )
                &&
                $validated['chauffeur_id']
            ) {
                $chauffeur =
                    User::find(
                        $validated['chauffeur_id']
                    );

                if (
                    !$chauffeur
                    ||
                    !$chauffeur->isAmbulancier()
                    ||
                    !$chauffeur->is_active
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

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Ambulance mise à jour avec succès.',

                    'data' =>
    (new AmbulanceResource(
        $ambulance
    ))->resolve(
        $request
    ),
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
                'Impossible de modifier l’ambulance pour le moment.',
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUT LEGACY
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
            &&
            !$request->filled(
                'statut_disponibilite'
            )
            &&
            !$request->filled('statut')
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

                        if (
                            $statutTechnique
                            !== 'operationnelle'
                        ) {
                            $statutDisponibilite =
                                'indisponible';
                        }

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
    (new AmbulanceResource(
        $ambulance
    ))->resolve(
        $request
    ),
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
                    'L’état de cette ambulance ne peut pas être modifié actuellement.',
            ], 422);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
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

            if ($this->veutJson($request)) {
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

        } catch (RuntimeException $e) {
            return $this->errorResponse(
                $request,
                $e->getMessage(),
                422
            );

        } catch (Throwable $e) {
            Log::error(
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
                'Impossible de supprimer l’ambulance pour le moment.',
                500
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
            &&
            !$user->isAmbulancier()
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

        $this->appliquerVisibilite(
            $query,
            $user
        );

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
    | VISIBILITÉ AMBULANCE
    |--------------------------------------------------------------------------
    */

    private function appliquerVisibilite(
        Builder $query,
        User $user
    ): Builder {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isAmbulancier()) {
            return $query->whereHas(
                'affectationsService',
                function ($query) use ($user) {
                    $query
                        ->actives()
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        );
                }
            );
        }

        return $query->whereRaw(
            '1 = 0'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISER UNE AMBULANCE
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
                    ->actives()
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
    | V2 → V1
    |--------------------------------------------------------------------------
    */

    private function convertirStatutV2VersV1(
        string $statutTechnique,
        string $statutDisponibilite
    ): string {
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

    /*
    |--------------------------------------------------------------------------
    | V1 → V2
    |--------------------------------------------------------------------------
    */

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
    | ERROR RESPONSE
    |--------------------------------------------------------------------------
    */

    private function errorResponse(
        Request $request,
        string $message,
        int $status = 422,
        ?string $field = null
    ) {
        if ($this->veutJson($request)) {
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

    /*
    |--------------------------------------------------------------------------
    | VALIDATION RESPONSE
    |--------------------------------------------------------------------------
    */

    private function validationErrorResponse(
        Request $request,
        $errors
    ) {
        if ($this->veutJson($request)) {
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

    /*
    |--------------------------------------------------------------------------
    | JSON / API
    |--------------------------------------------------------------------------
    */

    private function veutJson(
        Request $request
    ): bool {
        return
            $request->is('api/*')
            ||
            $request->expectsJson();
    }
}