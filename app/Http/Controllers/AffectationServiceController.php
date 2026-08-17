<?php

namespace App\Http\Controllers;

use App\Services\DispatchQueueService;
use App\Models\AffectationService;
use App\Models\Ambulance;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class AffectationServiceController extends Controller
{
    /*
        __Constructeur
    */
    public function __construct(
        protected DispatchQueueService $dispatchQueueService
    ) {
    }
    /*
    |--------------------------------------------------------------------------
    | LISTE / PILOTAGE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->verifierAdministrateur($request);

        $query = AffectationService::query()
            ->with([
                'ambulance',
                'ambulancier',
            ]);

        /*
        |--------------------------------------------------------------------------
        | RECHERCHE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('q')) {
            $search = trim(
                (string) $request->input('q')
            );

            $query->where(
                function (Builder $query) use ($search) {
                    $query
                        ->whereHas(
                            'ambulancier',
                            function (Builder $query) use ($search) {
                                $query
                                    ->where(
                                        'name',
                                        'ILIKE',
                                        '%' . $search . '%'
                                    )
                                    ->orWhere(
                                        'email',
                                        'ILIKE',
                                        '%' . $search . '%'
                                    );
                            }
                        )
                        ->orWhereHas(
                            'ambulance',
                            function (Builder $query) use ($search) {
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
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTRE AMBULANCIER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('ambulancier_id')) {
            $query->where(
                'ambulancier_user_id',
                (int) $request->input(
                    'ambulancier_id'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTRE AMBULANCE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('ambulance_id')) {
            $query->where(
                'ambulance_id',
                (int) $request->input(
                    'ambulance_id'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTRE STATUT
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut')) {
            $statut = (string) $request->input(
                'statut'
            );

            if (
                in_array(
                    $statut,
                    AffectationService::STATUTS,
                    true
                )
            ) {
                $query->where(
                    'statut',
                    $statut
                );
            }

            /*
             * Garde encore marquée active alors que
             * sa fin planifiée est dépassée.
             */
            if ($statut === 'expire') {
                $query
                    ->where(
                        'statut',
                        AffectationService::STATUT_ACTIF
                    )
                    ->whereNotNull(
                        'fin_service'
                    )
                    ->where(
                        'fin_service',
                        '<',
                        now()
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TRI / PAGINATION
        |--------------------------------------------------------------------------
        */

        $affectations = $query
            ->orderByRaw(
                "
                CASE
                    WHEN statut = 'actif' THEN 0
                    WHEN statut = 'planifie' THEN 1
                    WHEN statut = 'termine' THEN 2
                    WHEN statut = 'annule' THEN 3
                    ELSE 4
                END
                "
            )
            ->orderByDesc(
                'debut_service'
            )
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | DONNÉES FILTRES
        |--------------------------------------------------------------------------
        */

        $ambulanciers = User::query()
            ->ambulanciers()
            ->actifs()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
            ]);

        $ambulances = Ambulance::query()
            ->orderBy(
                'immatriculation'
            )
            ->get([
                'id',
                'immatriculation',
                'marque',
                'modele',
                'statut_technique',
                'statut_disponibilite',
            ]);

        $stats = $this->statistiques();

        return view(
            'affectations-service.index',
            compact(
                'affectations',
                'ambulanciers',
                'ambulances',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE PLANIFICATION
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $this->verifierAdministrateur($request);

        $ambulanciers = User::query()
            ->ambulanciers()
            ->actifs()
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
                'telephone',
            ]);

        /*
         * Pour une garde future, l'ambulance peut être
         * actuellement occupée.
         *
         * Elle doit toutefois être techniquement
         * opérationnelle lors de la planification.
         */
        $ambulances = Ambulance::query()
            ->where(
                'statut_technique',
                'operationnelle'
            )
            ->orderBy(
                'immatriculation'
            )
            ->get([
                'id',
                'immatriculation',
                'marque',
                'modele',
                'statut_technique',
                'statut_disponibilite',
            ]);

        return view(
            'affectations-service.create',
            compact(
                'ambulanciers',
                'ambulances'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PLANIFIER UNE GARDE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->verifierAdministrateur($request);

        $validated = $request->validate(
            [
                'ambulance_id' => [
                    'required',
                    'integer',
                    'exists:ambulances,id',
                ],

                'ambulancier_user_id' => [
                    'required',
                    'integer',
                    'exists:users,id',
                ],

                'debut_service' => [
                    'required',
                    'date',
                ],

                'fin_service' => [
                    'required',
                    'date',
                    'after:debut_service',
                ],
            ],
            [
                'ambulance_id.required' =>
                    'Veuillez sélectionner une ambulance.',

                'ambulance_id.exists' =>
                    'L’ambulance sélectionnée est introuvable.',

                'ambulancier_user_id.required' =>
                    'Veuillez sélectionner un ambulancier.',

                'ambulancier_user_id.exists' =>
                    'L’ambulancier sélectionné est introuvable.',

                'debut_service.required' =>
                    'La date de début est obligatoire.',

                'fin_service.required' =>
                    'La date de fin est obligatoire.',

                'fin_service.after' =>
                    'La fin du service doit être postérieure au début.',
            ]
        );

        $debut = Carbon::parse(
            $validated['debut_service']
        );

        $fin = Carbon::parse(
            $validated['fin_service']
        );

        /*
         * Tolérance de cinq minutes afin qu'un formulaire
         * ouvert quelques minutes auparavant ne soit pas
         * rejeté inutilement.
         */
        if (
            $debut->lt(
                now()->subMinutes(5)
            )
        ) {
            throw ValidationException::withMessages([
                'debut_service' =>
                    'La garde ne peut pas être planifiée dans le passé.',
            ]);
        }

        try {
            DB::transaction(
                function () use (
                    $validated,
                    $debut,
                    $fin
                ) {
                    /*
                     * Verrouillage des ressources pour réduire
                     * les risques de planification concurrente.
                     */
                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $validated['ambulance_id']
                        );

                    $ambulancier = User::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $validated['ambulancier_user_id']
                        );

                    /*
                     * Validation de l'ambulancier.
                     */
                    if (
                        !$ambulancier
                            ->isAmbulancier()
                    ) {
                        throw ValidationException::withMessages([
                            'ambulancier_user_id' =>
                                'L’utilisateur sélectionné n’est pas un ambulancier.',
                        ]);
                    }

                    if (
                        !$ambulancier
                            ->is_active
                    ) {
                        throw ValidationException::withMessages([
                            'ambulancier_user_id' =>
                                'Cet ambulancier est actuellement désactivé.',
                        ]);
                    }

                    /*
                     * Une ambulance techniquement non
                     * opérationnelle ne peut pas être planifiée.
                     */
                    if (
                        $ambulance
                            ->statut_technique
                        !== 'operationnelle'
                    ) {
                        throw ValidationException::withMessages([
                            'ambulance_id' =>
                                'Cette ambulance n’est pas techniquement opérationnelle.',
                        ]);
                    }

                    /*
                     * Chevauchements.
                     */
                    $this->verifierChevauchements(
                        ambulanceId:
                            $ambulance->id,

                        ambulancierId:
                            $ambulancier->id,

                        debut:
                            $debut,

                        fin:
                            $fin
                    );

                    /*
                     * Création de la garde.
                     */
                    $affectation =
                        AffectationService::create([
                            'ambulance_id' =>
                                $ambulance->id,

                            'ambulancier_user_id' =>
                                $ambulancier->id,

                            'debut_service' =>
                                $debut,

                            'fin_service' =>
                                $fin,

                            'statut' =>
                                AffectationService::STATUT_PLANIFIE,
                        ]);

                    /*
                     * Audit.
                     */
                    AuditLog::enregistrer(
                        action:
                            'garde_planifiee',

                        entityType:
                            'affectation_service',

                        entityId:
                            $affectation->id,

                        oldValues:
                            null,

                        newValues: [
                            'ambulance_id' =>
                                $ambulance->id,

                            'ambulancier_user_id' =>
                                $ambulancier->id,

                            'debut_service' =>
                                $affectation
                                    ->debut_service
                                    ?->toIso8601String(),

                            'fin_service' =>
                                $affectation
                                    ->fin_service
                                    ?->toIso8601String(),

                            'statut' =>
                                $affectation->statut,
                        ]
                    );
                },
                3
            );

            return redirect()
                ->route(
                    'affectations-service.index'
                )
                ->with(
                    'success',
                    'La garde a été planifiée avec succès.'
                );

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            Log::error(
                'Erreur planification affectation service',
                [
                    'user_id' =>
                        $request->user()?->id,

                    'ambulance_id' =>
                        $validated['ambulance_id']
                        ?? null,

                    'ambulancier_user_id' =>
                        $validated['ambulancier_user_id']
                        ?? null,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return back()
                ->withInput()
                ->withErrors([
                    'service' =>
                        'Impossible de planifier cette garde pour le moment.',
                ]);
        }
    }

    /*
|--------------------------------------------------------------------------
| DÉMARRER UNE GARDE
|--------------------------------------------------------------------------
*/

public function demarrer(
    Request $request,
    AffectationService $affectation
) {
    $this->verifierAdministrateur(
        $request
    );

    try {
        /*
        |--------------------------------------------------------------------------
        | 1. ACTIVER LA GARDE
        |--------------------------------------------------------------------------
        |
        | La transaction ne s'occupe que de rendre
        | la ressource opérationnellement disponible.
        |
        | Le traitement de la file sera exécuté
        | uniquement APRÈS le commit.
        |
        */

        DB::transaction(
            function () use (
                $affectation
            ) {
                $service =
                    AffectationService::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $affectation->id
                        );

                /*
                |--------------------------------------------------------------------------
                | GARDE PLANIFIÉE
                |--------------------------------------------------------------------------
                */

                if (
                    !$service->estPlanifiee()
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'Seule une garde planifiée peut être démarrée.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | PÉRIODE DE SERVICE
                |--------------------------------------------------------------------------
                */

                if (
                    $service->fin_service
                    &&
                    now()->gte(
                        $service->fin_service
                    )
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'La période planifiée de cette garde est déjà terminée.',
                    ]);
                }

                /*
                 * Tolérance de cinq minutes avant
                 * le début prévu.
                 */
                if (
                    $service->debut_service
                    &&
                    now()->lt(
                        $service
                            ->debut_service
                            ->copy()
                            ->subMinutes(5)
                    )
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'Cette garde ne peut pas encore être démarrée.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | VERROUILLER LES RESSOURCES
                |--------------------------------------------------------------------------
                */

                $ambulance =
                    Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $service->ambulance_id
                        );

                $ambulancier =
                    User::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $service->ambulancier_user_id
                        );

                /*
                |--------------------------------------------------------------------------
                | AMBULANCIER
                |--------------------------------------------------------------------------
                */

                if (
                    !$ambulancier->isAmbulancier()
                    ||
                    !$ambulancier->is_active
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'L’ambulancier associé à cette garde n’est pas disponible.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | AMBULANCE
                |--------------------------------------------------------------------------
                */

                if (
                    $ambulance->statut_technique
                    !==
                    'operationnelle'
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'L’ambulance n’est pas techniquement opérationnelle.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | PAS DE DOUBLE GARDE AMBULANCIER
                |--------------------------------------------------------------------------
                */

                $autreServiceAmbulancier =
                    AffectationService::query()
                        ->actives()
                        ->where(
                            'ambulancier_user_id',
                            $ambulancier->id
                        )
                        ->where(
                            'id',
                            '<>',
                            $service->id
                        )
                        ->exists();

                if (
                    $autreServiceAmbulancier
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'Cet ambulancier possède déjà une garde active.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | PAS DE DOUBLE GARDE AMBULANCE
                |--------------------------------------------------------------------------
                */

                $autreServiceAmbulance =
                    AffectationService::query()
                        ->actives()
                        ->where(
                            'ambulance_id',
                            $ambulance->id
                        )
                        ->where(
                            'id',
                            '<>',
                            $service->id
                        )
                        ->exists();

                if (
                    $autreServiceAmbulance
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'Cette ambulance possède déjà une garde active.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | PAS D'INTERVENTION ACTIVE
                |--------------------------------------------------------------------------
                */

                if (
                    $ambulance
                        ->aUneInterventionActive()
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'Cette ambulance possède déjà une intervention active.',
                    ]);
                }

                if (
                    $ambulancier
                        ->interventionActive()
                ) {
                    throw ValidationException::withMessages([
                        'service' =>
                            'Cet ambulancier possède déjà une intervention active.',
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | ÉTATS AVANT MODIFICATION
                |--------------------------------------------------------------------------
                */

                $ancienEtatService = [
                    'statut' =>
                        $service->statut,

                    'debut_service' =>
                        $service
                            ->debut_service
                            ?->toIso8601String(),

                    'fin_service' =>
                        $service
                            ->fin_service
                            ?->toIso8601String(),
                ];

                $ancienEtatAmbulance = [
                    'statut_disponibilite' =>
                        $ambulance
                            ->statut_disponibilite,
                ];

                /*
                |--------------------------------------------------------------------------
                | ACTIVER LA GARDE
                |--------------------------------------------------------------------------
                */

                $service->update([
                    'debut_service' =>
                        now(),

                    'statut' =>
                        AffectationService::STATUT_ACTIF,
                ]);

                /*
                |--------------------------------------------------------------------------
                | RENDRE L'AMBULANCE DISPONIBLE
                |--------------------------------------------------------------------------
                |
                | La disponibilité réelle sera ensuite
                | contrôlée par DispatchService.
                |
                */

                $ambulance->update([
                    'statut_disponibilite' =>
                        'disponible',
                ]);

                /*
                |--------------------------------------------------------------------------
                | AUDIT
                |--------------------------------------------------------------------------
                */

                AuditLog::enregistrer(
                    action:
                        'garde_demarrage',

                    entityType:
                        'affectation_service',

                    entityId:
                        $service->id,

                    oldValues: [
                        'service' =>
                            $ancienEtatService,

                        'ambulance' =>
                            $ancienEtatAmbulance,
                    ],

                    newValues: [
                        'service' => [
                            'statut' =>
                                $service->statut,

                            'debut_service' =>
                                $service
                                    ->debut_service
                                    ?->toIso8601String(),

                            'fin_service' =>
                                $service
                                    ->fin_service
                                    ?->toIso8601String(),

                            'ambulance_id' =>
                                $service
                                    ->ambulance_id,

                            'ambulancier_user_id' =>
                                $service
                                    ->ambulancier_user_id,
                        ],

                        'ambulance' => [
                            'id' =>
                                $ambulance->id,

                            'statut_disponibilite' =>
                                $ambulance
                                    ->statut_disponibilite,
                        ],
                    ]
                );
            },

            3
        );

        /*
        |--------------------------------------------------------------------------
        | 2. TRANSACTION COMMITÉE
        |--------------------------------------------------------------------------
        |
        | À partir d'ici :
        |
        | - la garde est active ;
        | - l'ambulance est disponible ;
        | - DispatchService peut donc la voir.
        |
        */


        /*
        |--------------------------------------------------------------------------
        | 3. RETRAITER LA FILE D'ATTENTE
        |--------------------------------------------------------------------------
        |
        | Une nouvelle ressource vient d'être rendue
        | potentiellement mobilisable.
        |
        | On donne immédiatement au moteur la possibilité
        | d'affecter l'alerte prioritaire.
        |
        */

        $intervention =
            $this
                ->dispatchQueueService
                ->traiter();


        /*
        |--------------------------------------------------------------------------
        | 4. RÉPONSE
        |--------------------------------------------------------------------------
        */

        if (
            $intervention
        ) {
            return back()->with(
                'success',
                'La garde est maintenant active. Une alerte en attente a été automatiquement affectée à cette équipe.'
            );
        }

        return back()->with(
            'success',
            'La garde est maintenant active. L’ambulance peut être mobilisée et la file d’attente a été vérifiée.'
        );

    } catch (ValidationException $e) {
        return back()
            ->withErrors(
                $e->errors()
            );

    } catch (Throwable $e) {
        Log::error(
            'Erreur démarrage affectation service',
            [
                'affectation_id' =>
                    $affectation->id,

                'user_id' =>
                    $request
                        ->user()
                        ?->id,

                'error' =>
                    $e->getMessage(),
            ]
        );

        return back()->withErrors([
            'service' =>
                'Impossible de démarrer cette garde pour le moment.',
        ]);
    }
}

    /*
    |--------------------------------------------------------------------------
    | TERMINER UNE GARDE
    |--------------------------------------------------------------------------
    */

    public function terminer(
        Request $request,
        AffectationService $affectation
    ) {
        $this->verifierAdministrateur($request);

        try {
            DB::transaction(
                function () use (
                    $affectation
                ) {
                    $service =
                        AffectationService::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $affectation->id
                            );

                    if (
                        $service->statut
                        !==
                        AffectationService::STATUT_ACTIF
                    ) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Seule une garde active peut être terminée.',
                        ]);
                    }

                    $ambulance =
                        Ambulance::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $service
                                    ->ambulance_id
                            );

                    $ambulancier =
                        User::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $service
                                    ->ambulancier_user_id
                            );

                    /*
                     * On ne libère jamais une équipe
                     * pendant une intervention.
                     */
                    if (
                        $ambulance
                            ->aUneInterventionActive()
                    ) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Impossible de terminer la garde : l’ambulance possède une intervention active.',
                        ]);
                    }

                    if (
                        $ambulancier
                            ->interventionActive()
                    ) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Impossible de terminer la garde : l’ambulancier possède une intervention active.',
                        ]);
                    }

                    /*
                     * États avant modification.
                     */
                    $ancienEtatService = [
                        'statut' =>
                            $service->statut,

                        'debut_service' =>
                            $service
                                ->debut_service
                                ?->toIso8601String(),

                        'fin_service' =>
                            $service
                                ->fin_service
                                ?->toIso8601String(),
                    ];

                    $ancienEtatAmbulance = [
                        'statut_disponibilite' =>
                            $ambulance
                                ->statut_disponibilite,
                    ];

                    /*
                     * Terminer la garde.
                     */
                    $service->update([
                        'fin_service' =>
                            now(),

                        'statut' =>
                            AffectationService::STATUT_TERMINE,
                    ]);

                    /*
                     * Vérifier s'il existe malgré tout
                     * une autre garde active sur l'ambulance.
                     */
                    $autreServiceActif =
                        AffectationService::query()
                            ->actives()
                            ->where(
                                'ambulance_id',
                                $ambulance->id
                            )
                            ->where(
                                'id',
                                '<>',
                                $service->id
                            )
                            ->exists();

                    if (
                        !$autreServiceActif
                    ) {
                        $ambulance->update([
                            'statut_disponibilite' =>
                                'indisponible',
                        ]);
                    }

                    /*
                     * Audit.
                     */
                    AuditLog::enregistrer(
                        action:
                            'garde_terminee',

                        entityType:
                            'affectation_service',

                        entityId:
                            $service->id,

                        oldValues: [
                            'service' =>
                                $ancienEtatService,

                            'ambulance' =>
                                $ancienEtatAmbulance,
                        ],

                        newValues: [
                            'service' => [
                                'statut' =>
                                    $service->statut,

                                'debut_service' =>
                                    $service
                                        ->debut_service
                                        ?->toIso8601String(),

                                'fin_service' =>
                                    $service
                                        ->fin_service
                                        ?->toIso8601String(),

                                'ambulance_id' =>
                                    $service
                                        ->ambulance_id,

                                'ambulancier_user_id' =>
                                    $service
                                        ->ambulancier_user_id,
                            ],

                            'ambulance' => [
                                'id' =>
                                    $ambulance->id,

                                'statut_disponibilite' =>
                                    $ambulance
                                        ->statut_disponibilite,
                            ],
                        ]
                    );
                },
                3
            );

            return back()->with(
                'success',
                'La garde a été terminée avec succès.'
            );

        } catch (ValidationException $e) {
            return back()
                ->withErrors(
                    $e->errors()
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur fin affectation service',
                [
                    'affectation_id' =>
                        $affectation->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return back()->withErrors([
                'service' =>
                    'Impossible de terminer cette garde pour le moment.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULER UNE GARDE PLANIFIÉE
    |--------------------------------------------------------------------------
    */

    public function annuler(
        Request $request,
        AffectationService $affectation
    ) {
        $this->verifierAdministrateur($request);

        try {
            DB::transaction(
                function () use (
                    $affectation
                ) {
                    $service =
                        AffectationService::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $affectation->id
                            );

                    if (
                        !$service
                            ->estPlanifiee()
                    ) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Seule une garde planifiée peut être annulée.',
                        ]);
                    }

                    /*
                     * État avant modification.
                     */
                    $ancienEtat = [
                        'statut' =>
                            $service->statut,

                        'debut_service' =>
                            $service
                                ->debut_service
                                ?->toIso8601String(),

                        'fin_service' =>
                            $service
                                ->fin_service
                                ?->toIso8601String(),

                        'ambulance_id' =>
                            $service
                                ->ambulance_id,

                        'ambulancier_user_id' =>
                            $service
                                ->ambulancier_user_id,
                    ];

                    /*
                     * Annulation.
                     */
                    $service->update([
                        'statut' =>
                            AffectationService::STATUT_ANNULE,
                    ]);

                    /*
                     * Audit.
                     */
                    AuditLog::enregistrer(
                        action:
                            'garde_annulee',

                        entityType:
                            'affectation_service',

                        entityId:
                            $service->id,

                        oldValues:
                            $ancienEtat,

                        newValues: [
                            'statut' =>
                                $service->statut,

                            'debut_service' =>
                                $service
                                    ->debut_service
                                    ?->toIso8601String(),

                            'fin_service' =>
                                $service
                                    ->fin_service
                                    ?->toIso8601String(),

                            'ambulance_id' =>
                                $service
                                    ->ambulance_id,

                            'ambulancier_user_id' =>
                                $service
                                    ->ambulancier_user_id,
                        ]
                    );
                },
                3
            );

            return back()->with(
                'success',
                'La garde planifiée a été annulée.'
            );

        } catch (ValidationException $e) {
            return back()
                ->withErrors(
                    $e->errors()
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur annulation affectation service',
                [
                    'affectation_id' =>
                        $affectation->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return back()->withErrors([
                'service' =>
                    'Impossible d’annuler cette garde pour le moment.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    private function statistiques(): array
    {
        $servicesActifs =
            AffectationService::query()
                ->actives()
                ->count();

        $servicesPlanifies =
            AffectationService::query()
                ->planifiees()
                ->where(
                    'debut_service',
                    '>=',
                    now()
                )
                ->count();

        $servicesExpires =
            AffectationService::query()
                ->where(
                    'statut',
                    AffectationService::STATUT_ACTIF
                )
                ->whereNotNull(
                    'fin_service'
                )
                ->where(
                    'fin_service',
                    '<',
                    now()
                )
                ->count();

        $ambulancesCouvertes =
            AffectationService::query()
                ->actives()
                ->distinct()
                ->count(
                    'ambulance_id'
                );

        $ambulanciersSansService =
            User::query()
                ->ambulanciers()
                ->actifs()
                ->whereDoesntHave(
                    'affectationsService',
                    fn (Builder $query) =>
                        $query->actives()
                )
                ->count();

        $servicesTerminesMois =
            AffectationService::query()
                ->terminees()
                ->whereBetween(
                    'fin_service',
                    [
                        now()
                            ->copy()
                            ->startOfMonth(),

                        now()
                            ->copy()
                            ->endOfMonth(),
                    ]
                )
                ->count();

        /*
         * Même définition que le dispatch :
         *
         * - ambulance disponible ;
         * - GPS connu ;
         * - garde active ;
         * - aucune intervention active.
         */
        $ambulancesDispatchables =
            Ambulance::query()
                ->disponible()
                ->whereNotNull(
                    'latitude'
                )
                ->whereNotNull(
                    'longitude'
                )
                ->whereHas(
                    'affectationsService',
                    fn (Builder $query) =>
                        $query->actives()
                )
                ->whereDoesntHave(
                    'interventions',
                    fn (Builder $query) =>
                        $query->actives()
                )
                ->count();

        return [
            'services_actifs' =>
                $servicesActifs,

            'services_planifies' =>
                $servicesPlanifies,

            'services_expires' =>
                $servicesExpires,

            'ambulances_couvertes' =>
                $ambulancesCouvertes,

            'ambulanciers_sans_service' =>
                $ambulanciersSansService,

            'services_termines_mois' =>
                $servicesTerminesMois,

            'ambulances_dispatchables' =>
                $ambulancesDispatchables,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CHEVAUCHEMENTS
    |--------------------------------------------------------------------------
    */

    private function verifierChevauchements(
        int $ambulanceId,
        int $ambulancierId,
        Carbon $debut,
        Carbon $fin
    ): void {
        /*
         * Deux périodes se chevauchent si :
         *
         * ancien.debut < nouveau.fin
         * ET
         * ancien.fin > nouveau.debut
         *
         * Une fin NULL est considérée comme sans limite.
         */
        $periode =
            AffectationService::query()
                ->whereIn(
                    'statut',
                    [
                        AffectationService::STATUT_PLANIFIE,
                        AffectationService::STATUT_ACTIF,
                    ]
                )
                ->where(
                    'debut_service',
                    '<',
                    $fin
                )
                ->where(
                    function (Builder $query) use ($debut) {
                        $query
                            ->whereNull(
                                'fin_service'
                            )
                            ->orWhere(
                                'fin_service',
                                '>',
                                $debut
                            );
                    }
                );

        $conflitAmbulance =
            (clone $periode)
                ->where(
                    'ambulance_id',
                    $ambulanceId
                )
                ->exists();

        if (
            $conflitAmbulance
        ) {
            throw ValidationException::withMessages([
                'ambulance_id' =>
                    'Cette ambulance possède déjà une garde planifiée ou active sur cette période.',
            ]);
        }

        $conflitAmbulancier =
            (clone $periode)
                ->where(
                    'ambulancier_user_id',
                    $ambulancierId
                )
                ->exists();

        if (
            $conflitAmbulancier
        ) {
            throw ValidationException::withMessages([
                'ambulancier_user_id' =>
                    'Cet ambulancier possède déjà une garde planifiée ou active sur cette période.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATION
    |--------------------------------------------------------------------------
    */

    private function verifierAdministrateur(
        Request $request
    ): void {
        abort_unless(
            $request->user()
            &&
            $request->user()->isAdmin(),
            403
        );
    }
}