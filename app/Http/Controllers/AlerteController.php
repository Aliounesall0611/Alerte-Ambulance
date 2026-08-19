<?php

namespace App\Http\Controllers;

use App\Events\NouvelleAlerteEvent;
use App\Events\StatutAlerteChangeEvent;
use App\Models\Alerte;
use App\Models\Etudiant;
use App\Models\EvaluationTriage;
use App\Models\Intervention;
use App\Models\User;
use App\Services\AlerteWorkflowService;
use App\Services\DispatchService;
use App\Services\InterventionService;
use App\Services\TriageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\AlerteResource;
use App\Http\Resources\InterventionResource;
use RuntimeException;
use Throwable;

class AlerteController extends Controller
{
    public function __construct(
        protected AlerteWorkflowService $alerteWorkflowService,
        protected DispatchService $dispatchService,
        protected InterventionService $interventionService,
        protected TriageService $triageService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES ALERTES
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

        $query =
            Alerte::query()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',

                    'interventions' => function ($query) use ($user) {
                        $query
                            ->with([
                                'ambulance',
                                'ambulancier',
                            ])
                            ->latest('affectee_at');

                        /*
                         * Un ambulancier ne doit jamais recevoir
                         * les interventions de ses collègues.
                         */
                        if ($user->isAmbulancier()) {
                            $query->where(
                                'ambulancier_user_id',
                                $user->id
                            );
                        }
                    },
                ]);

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
        | FILTRES
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut_v2')) {
            $query->where(
                'statut_v2',
                $request->input('statut_v2')
            );
        }

        /*
         * Compatibilité temporaire V1.
         */
        if ($request->filled('statut')) {
            $query->where(
                'statut',
                $request->input('statut')
            );
        }

        if ($request->filled('niveau_urgence')) {
            $this->appliquerFiltreNiveauUrgence(
                $query,
                (string) $request->input('niveau_urgence')
            );
        }

        if ($request->filled('date_debut')) {
            $query->whereDate(
                'date_heure',
                '>=',
                $request->input('date_debut')
            );
        }

        if ($request->filled('date_fin')) {
            $query->whereDate(
                'date_heure',
                '<=',
                $request->input('date_fin')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $alertes =
            $query
                ->orderByDesc('date_heure')
                ->paginate(15)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $statsQuery =
            Alerte::query();

        $this->appliquerVisibilite(
            $statsQuery,
            $user
        );

        $stats = [
            'total' =>
                (clone $statsQuery)
                    ->count(),

            'en_cours' =>
                (clone $statsQuery)
                    ->v2Actives()
                    ->count(),

            'terminees' =>
                (clone $statsQuery)
                    ->where(
                        'statut_v2',
                        'cloturee'
                    )
                    ->count(),

            'annulees' =>
                (clone $statsQuery)
                    ->where(
                        'statut_v2',
                        'annulee'
                    )
                    ->count(),

            'aujourdhui' =>
                (clone $statsQuery)
                    ->whereDate(
                        'date_heure',
                        today()
                    )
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
                    'alertes' =>
                        $alertes,

                    'stats' =>
                        $stats,
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | WEB
        |--------------------------------------------------------------------------
        */

        return view(
            'alertes.index',
            compact(
                'alertes',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $user =
            auth()->user();

        if (
            !$user
            ||
            (
                !$user->isEtudiant()
                &&
                !$user->isAdmin()
            )
        ) {
            abort(
                403,
                'Vous n’êtes pas autorisé à créer une alerte.'
            );
        }

        $etudiants =
            null;

        if ($user->isAdmin()) {
            $etudiants =
                Etudiant::query()
                    ->with('user')
                    ->orderBy('nom')
                    ->orderBy('prenom')
                    ->get();
        }

        return view(
            'alertes.create',
            compact(
                'etudiants'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CRÉATION D'UNE ALERTE V2
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validator =
            Validator::make(
                $request->all(),
                [
                    'description_etat' =>
                        'required|string|min:10|max:1000',

                    'localisation' =>
                        'required|string|max:255',

                    'latitude' =>
                        'required|numeric|between:-90,90',

                    'longitude' =>
                        'required|numeric|between:-180,180',

                    'precision_gps' =>
                        'nullable|numeric|min:0',

                    'premiers_soins' =>
                        'nullable|string|max:500',

                    'type_urgence' =>
                        'nullable|string|max:50',

                    'telephone_contact' =>
                        'nullable|string|max:20',

                    'point_rdv' =>
                        'nullable|string|max:255',

                    /*
                    |--------------------------------------------------------------------------
                    | PRÉ-TRIAGE
                    |--------------------------------------------------------------------------
                    */

                    'triage_conscience' =>
                        'required|in:normale,alteree,inconsciente',

                    'triage_respiration' =>
                        'required|in:normale,difficile,absente_ou_anormale',

                    'triage_saignement_abondant' =>
                        'required|boolean',

                    'triage_douleur_intense' =>
                        'required|boolean',

                    'triage_traumatisme_majeur' =>
                        'required|boolean',

                    /*
                     * Administrateur uniquement.
                     */
                    'etudiant_id' =>
                        'nullable|exists:etudiants,id',
                ],
                [
                    'triage_conscience.required' =>
                        'Indiquez l’état de conscience de la victime.',

                    'triage_conscience.in' =>
                        'L’état de conscience indiqué est invalide.',

                    'triage_respiration.required' =>
                        'Indiquez comment la victime respire.',

                    'triage_respiration.in' =>
                        'L’état respiratoire indiqué est invalide.',

                    'triage_saignement_abondant.required' =>
                        'Indiquez s’il existe un saignement important.',

                    'triage_saignement_abondant.boolean' =>
                        'La réponse concernant le saignement est invalide.',

                    'triage_douleur_intense.required' =>
                        'Indiquez si la douleur paraît très intense.',

                    'triage_douleur_intense.boolean' =>
                        'La réponse concernant la douleur est invalide.',

                    'triage_traumatisme_majeur.required' =>
                        'Indiquez s’il y a eu un traumatisme important.',

                    'triage_traumatisme_majeur.boolean' =>
                        'La réponse concernant le traumatisme est invalide.',
                ]
            );

        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator->errors()
            );
        }

        $user =
            $request->user();

        if (
            !$user
            ||
            (
                !$user->isEtudiant()
                &&
                !$user->isAdmin()
            )
        ) {
            return $this->errorResponse(
                $request,
                'Seuls les étudiants et administrateurs peuvent créer une alerte.',
                403
            );
        }

        try {
            /*
            |--------------------------------------------------------------------------
            | VICTIME
            |--------------------------------------------------------------------------
            */

            $etudiant =
                $this->resoudreEtudiantVictime(
                    $request,
                    $user
                );

            if (!$etudiant) {
                return $this->errorResponse(
                    $request,
                    'Aucun étudiant valide n’a été sélectionné.',
                    422
                );
            }

            /*
            |--------------------------------------------------------------------------
            | LIMITER LES ALERTES ACTIVES
            |--------------------------------------------------------------------------
            */

            if ($user->isEtudiant()) {
                $alertesActives =
                    Alerte::query()
                        ->where(
                            function ($query) use (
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
                        )
                        ->v2Actives()
                        ->count();

                if ($alertesActives >= 2) {
                    return $this->errorResponse(
                        $request,
                        'Vous avez déjà des alertes en cours. Attendez qu’elles soient terminées.',
                        422
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | PRÉ-TRIAGE
            |--------------------------------------------------------------------------
            */

            $triage =
                $this
                    ->triageService
                    ->evaluer(
                        $request
                    );

            $niveauCalcule =
                $triage[
                    'niveau_calcule'
                ];

            /*
            |--------------------------------------------------------------------------
            | TRANSACTION ALERTE + TRIAGE
            |--------------------------------------------------------------------------
            */

            $alerte =
                DB::transaction(
                    function () use (
                        $request,
                        $user,
                        $etudiant,
                        $triage,
                        $niveauCalcule
                    ) {
                        $alerte =
                            Alerte::create([
                                'etudiant_id' =>
                                    $etudiant->id,

                                'reference' =>
                                    $this->genererReferenceAlerte(),

                                'demandeur_user_id' =>
                                    $user->id,

                                'victime_etudiant_id' =>
                                    $etudiant->id,

                                'victime_type' =>
                                    $this->determinerTypeVictime(
                                        $user,
                                        $etudiant
                                    ),

                                'victime_nom' =>
                                    $etudiant->nom,

                                'victime_prenom' =>
                                    $etudiant->prenom,

                                'type_urgence' =>
                                    $request->input(
                                        'type_urgence',
                                        'autre'
                                    ),

                                'localisation' =>
                                    $request->input(
                                        'localisation'
                                    ),

                                'latitude' =>
                                    $request->input(
                                        'latitude'
                                    ),

                                'longitude' =>
                                    $request->input(
                                        'longitude'
                                    ),

                                'precision_gps' =>
                                    $request->input(
                                        'precision_gps'
                                    ),

                                'description_etat' =>
                                    $request->input(
                                        'description_etat'
                                    ),

                                'premiers_soins' =>
                                    $request->input(
                                        'premiers_soins'
                                    ),

                                'niveau_urgence' =>
                                    $niveauCalcule,

                                'niveau_signale' =>
                                    $niveauCalcule,

                                'niveau_evalue' =>
                                    null,

                                'statut' =>
                                    'envoyee',

                                'statut_v2' =>
                                    'soumise',

                                'telephone_contact' =>
                                    $request->input(
                                        'telephone_contact'
                                    )
                                    ?: $user->telephone
                                    ?: 'Non renseigné',

                                'point_rdv' =>
                                    $request->input(
                                        'point_rdv'
                                    ),

                                'date_heure' =>
                                    now(),

                                'ambulance_id' =>
                                    null,

                                'prise_en_charge_par' =>
                                    null,
                            ]);

                        $alerte
                            ->evaluationsTriage()
                            ->create([
                                'type_evaluation' =>
                                    EvaluationTriage::TYPE_AUTOMATIQUE,

                                'evalue_par_user_id' =>
                                    $user->id,

                                'conscience' =>
                                    $triage[
                                        'conscience'
                                    ],

                                'respiration' =>
                                    $triage[
                                        'respiration'
                                    ],

                                'saignement_abondant' =>
                                    $triage[
                                        'saignement_abondant'
                                    ],

                                'douleur_intense' =>
                                    $triage[
                                        'douleur_intense'
                                    ],

                                'traumatisme_majeur' =>
                                    $triage[
                                        'traumatisme_majeur'
                                    ],

                                'niveau_calcule' =>
                                    $niveauCalcule,

                                'version_algorithme' =>
                                    $triage[
                                        'version_algorithme'
                                    ],

                                'commentaire' =>
                                    null,
                            ]);

                        $alerte =
                            $this
                                ->alerteWorkflowService
                                ->transitionner(
                                    $alerte,
                                    'validee'
                                );

                        return $alerte
                            ->refresh();
                    },
                    attempts: 3
                );

            /*
            |--------------------------------------------------------------------------
            | BROADCAST
            |--------------------------------------------------------------------------
            */

            $this->broadcastNouvelleAlerte(
                $alerte,
                $user
            );

            /*
            |--------------------------------------------------------------------------
            | DISPATCH
            |--------------------------------------------------------------------------
            */

            $intervention =
                null;

            try {
                $intervention =
                    $this
                        ->dispatchService
                        ->dispatcher(
                            $alerte
                        );

            } catch (Throwable $e) {
                Log::error(
                    'Dispatch automatique impossible',
                    [
                        'alerte_id' =>
                            $alerte->id,

                        'user_id' =>
                            $user->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );

                $intervention =
                    $alerte
                        ->interventions()
                        ->actives()
                        ->latest(
                            'affectee_at'
                        )
                        ->first();
            }

            /*
            |--------------------------------------------------------------------------
            | RECHARGEMENT
            |--------------------------------------------------------------------------
            */

            $alerte
                ->refresh();

            $alerte
                ->load([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',
                    'evaluationTriageInitiale.evaluateur',
                    'derniereEvaluationTriage.evaluateur',

                    'evaluationsTriage' => function ($query) {
                        $query
                            ->with('evaluateur')
                            ->orderBy('created_at');
                    },

                    'interventions' => function ($query) {
                        $query
                            ->with([
                                'ambulance',
                                'ambulancier',
                            ])
                            ->latest('affectee_at');
                    },
                ]);

            if (!$intervention) {
                $intervention =
                    $alerte
                        ->interventions
                        ->first(
                            fn (Intervention $item) =>
                                $item->estActive()
                        );
            }

            /*
            |--------------------------------------------------------------------------
            | MESSAGE
            |--------------------------------------------------------------------------
            */

            if ($intervention) {
                $message =
                    'Alerte envoyée et ambulance affectée avec succès.';

            } elseif (
                $alerte->statut_v2
                === 'en_attente_ressource'
            ) {
                $message =
                    'Alerte envoyée avec succès. Aucune ambulance n’est disponible immédiatement. Votre alerte reste active et en attente d’une ressource.';

            } else {
                $message =
                    'Alerte envoyée avec succès. Recherche d’une ambulance en cours.';
            }

            /*
            |--------------------------------------------------------------------------
            | RÉPONSE
            |--------------------------------------------------------------------------
            */

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        $message,

                    'data' =>
    (new AlerteResource(
        $alerte
    ))->resolve(
        $request
    ),

'intervention' =>
    $intervention
        ? (new InterventionResource(
            $intervention
        ))->resolve(
            $request
        )
        : null,

                    'niveau_calcule' =>
                        $niveauCalcule,

                    'evaluation_triage' =>
    $user->isAdmin()
        ? $alerte
            ->evaluationTriageInitiale
        : null,
                ]);
            }

            return redirect()
                ->route(
                    'alertes.show',
                    $alerte->id
                )
                ->with(
                    'success',
                    $message
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur création alerte V2',
                [
                    'error' =>
                        $e->getMessage(),

                    'user_id' =>
                        $user?->id,
                ]
            );

            return $this->errorResponse(
                $request,
                'Une erreur est survenue lors de la création de l’alerte.',
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER UNE ALERTE
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        $id
    ) {
        /*
         * Charger d'abord uniquement l'alerte nécessaire
         * à la décision d'autorisation.
         */
        $alerte =
            Alerte::query()
                ->findOrFail(
                    $id
                );

        $user =
            $request->user();

        if (
            !$this->utilisateurPeutVoirAlerte(
                $user,
                $alerte
            )
        ) {
            abort(
                403,
                'Vous n’avez pas accès à cette alerte.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | RELATIONS COMMUNES
        |--------------------------------------------------------------------------
        */

        $alerte->load([
            'etudiant.user',
            'demandeur',
            'victimeEtudiant.user',

            'evaluationTriageInitiale.evaluateur',
            'derniereEvaluationTriage.evaluateur',

            'evaluationsTriage' => function ($query) {
                $query
                    ->with('evaluateur')
                    ->orderBy('created_at');
            },

            'historique' => function ($query) {
                $query
                    ->with('utilisateur')
                    ->latest();
            },
        ]);

        /*
        |--------------------------------------------------------------------------
        | INTERVENTIONS SELON LE RÔLE
        |--------------------------------------------------------------------------
        */

        if ($user->isAdmin()) {
            $alerte->load([
                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',

                            'historique' => function ($query) {
                                $query->orderBy(
                                    'created_at'
                                );
                            },

                            'positions' => function ($query) {
                                $query
                                    ->recentes()
                                    ->limit(100);
                            },
                        ])
                        ->latest(
                            'affectee_at'
                        );
                },
            ]);

        } elseif ($user->isAmbulancier()) {
            /*
             * L'ambulancier ne reçoit que SES interventions,
             * jamais celles d'un collègue.
             */
            $alerte->load([
                'interventions' => function ($query) use ($user) {
                    $query
                        ->where(
                            'ambulancier_user_id',
                            $user->id
                        )
                        ->with([
                            'ambulance',
                            'ambulancier',

                            'historique' => function ($query) {
                                $query->orderBy(
                                    'created_at'
                                );
                            },

                            'positions' => function ($query) {
                                $query
                                    ->recentes()
                                    ->limit(100);
                            },
                        ])
                        ->latest(
                            'affectee_at'
                        );
                },
            ]);

        } else {
            /*
             * Étudiant :
             *
             * - informations essentielles sur la mission ;
             * - pas d'historique GPS détaillé ;
             * - pas d'historique interne de l'intervention.
             */
            $alerte->load([
                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                        ])
                        ->latest(
                            'affectee_at'
                        )
                        ->limit(1);
                },
            ]);
        }

        $interventionActive =
            $alerte
                ->interventions
                ->first(
                    fn (Intervention $intervention) =>
                        $intervention->estActive()
                );

        $derniereIntervention =
            $alerte
                ->interventions
                ->first();

       if ($this->veutJson($request)) {
    return response()->json([
        'success' => true,

        'data' => [
            'alerte' =>
                (new AlerteResource(
                    $alerte
                ))->resolve(
                    $request
                ),

            'intervention_active' =>
                $interventionActive
                    ? (new InterventionResource(
                        $interventionActive
                    ))->resolve(
                        $request
                    )
                    : null,

            'derniere_intervention' =>
                $derniereIntervention
                    ? (new InterventionResource(
                        $derniereIntervention
                    ))->resolve(
                        $request
                    )
                    : null,
        ],
    ]);
}

        return view(
            'alertes.show',
            compact(
                'alerte',
                'interventionActive',
                'derniereIntervention'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTES EN COURS
    |--------------------------------------------------------------------------
    */

    public function enCours(Request $request)
    {
        $user =
            $request->user();

        $query =
            Alerte::query()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',

                    'interventions' => function ($query) use ($user) {
                        $query
                            ->with([
                                'ambulance',
                                'ambulancier',
                            ])
                            ->actives()
                            ->latest(
                                'affectee_at'
                            );

                        if ($user->isAmbulancier()) {
                            $query->where(
                                'ambulancier_user_id',
                                $user->id
                            );
                        }
                    },
                ]);

        $this->appliquerVisibilite(
            $query,
            $user
        );

        $query
            ->v2Actives()
            ->orderByDesc(
                'date_heure'
            );

        $alertes =
            $query->get();

        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    true,

                'data' =>
    AlerteResource::collection(
        $alertes
    )->resolve(
        $request
    ),
            ]);
        }

        return view(
            'alertes.en-cours',
            compact(
                'alertes'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORIQUE
    |--------------------------------------------------------------------------
    */

    public function historique(Request $request)
    {
        $user =
            $request->user();

        $query =
            Alerte::query()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',

                    'interventions' => function ($query) use ($user) {
                        $query
                            ->with([
                                'ambulance',
                                'ambulancier',
                            ])
                            ->latest(
                                'affectee_at'
                            );

                        if ($user->isAmbulancier()) {
                            $query->where(
                                'ambulancier_user_id',
                                $user->id
                            );
                        }
                    },
                ]);

        $this->appliquerVisibilite(
            $query,
            $user
        );

        if ($request->filled('statut_v2')) {
            $query->where(
                'statut_v2',
                $request->input(
                    'statut_v2'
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

        if ($request->filled('niveau_urgence')) {
            $this->appliquerFiltreNiveauUrgence(
                $query,
                (string) $request->input(
                    'niveau_urgence'
                )
            );
        }

        if ($request->filled('date_debut')) {
            $query->whereDate(
                'date_heure',
                '>=',
                $request->input(
                    'date_debut'
                )
            );
        }

        if ($request->filled('date_fin')) {
            $query->whereDate(
                'date_heure',
                '<=',
                $request->input(
                    'date_fin'
                )
            );
        }

        $alertes =
            $query
                ->orderByDesc(
                    'date_heure'
                )
                ->paginate(20)
                ->withQueryString();

        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    true,

                'data' =>
                    $alertes,
            ]);
        }

        return view(
            'alertes.historique',
            compact(
                'alertes'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    public function statistiques(Request $request)
    {
        $user =
            $request->user();

        $query =
            Alerte::query();

        $this->appliquerVisibilite(
            $query,
            $user
        );

        if ($request->filled('debut')) {
            $query->whereDate(
                'date_heure',
                '>=',
                $request->input(
                    'debut'
                )
            );
        }

        if ($request->filled('fin')) {
            $query->whereDate(
                'date_heure',
                '<=',
                $request->input(
                    'fin'
                )
            );
        }

        $stats = [
            'total' =>
                (clone $query)
                    ->count(),

            'par_statut_v2' =>
                (clone $query)
                    ->select(
                        'statut_v2',
                        DB::raw(
                            'count(*) as total'
                        )
                    )
                    ->groupBy(
                        'statut_v2'
                    )
                    ->get(),

            'par_statut' =>
                (clone $query)
                    ->select(
                        'statut',
                        DB::raw(
                            'count(*) as total'
                        )
                    )
                    ->groupBy(
                        'statut'
                    )
                    ->get(),

            'par_niveau_urgence' =>
                (clone $query)
                    ->selectRaw(
                        '
                        COALESCE(
                            niveau_evalue,
                            niveau_signale,
                            niveau_urgence
                        ) as niveau,
                        COUNT(*) as total
                        '
                    )
                    ->groupByRaw(
                        '
                        COALESCE(
                            niveau_evalue,
                            niveau_signale,
                            niveau_urgence
                        )
                        '
                    )
                    ->get(),

            'en_cours' =>
                (clone $query)
                    ->v2Actives()
                    ->count(),

            'terminees' =>
                (clone $query)
                    ->where(
                        'statut_v2',
                        'cloturee'
                    )
                    ->count(),

            'annulees' =>
                (clone $query)
                    ->where(
                        'statut_v2',
                        'annulee'
                    )
                    ->count(),

            'temps_moyen_reponse' =>
                $this
                    ->calculerTempsMoyenReponseV2(
                        clone $query
                    ),

            'temps_moyen_intervention' =>
                $this
                    ->calculerTempsMoyenInterventionV2(
                        clone $query
                    ),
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
    | ROUTE LEGACY : ACCEPT
    |--------------------------------------------------------------------------
    */

    public function accept(
        Request $request,
        $id
    ) {
        $user =
            $request->user();

        if (!$user->isAmbulancier()) {
            return $this->errorResponse(
                $request,
                'Seuls les ambulanciers peuvent accepter une intervention.',
                403
            );
        }

        $alerte =
            Alerte::findOrFail(
                $id
            );

        $intervention =
            $alerte
                ->interventions()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->where(
                    'statut',
                    Intervention::STATUT_AFFECTEE
                )
                ->latest(
                    'affectee_at'
                )
                ->first();

        if (!$intervention) {
            return $this->errorResponse(
                $request,
                'Aucune intervention en attente d’acceptation ne vous est affectée pour cette alerte.',
                422
            );
        }

        try {
            $intervention =
                $this
                    ->interventionService
                    ->accepter(
                        $intervention,
                        $user
                    );

            return $this->legacySuccessResponse(
                $request,
                $alerte,
                $intervention,
                'Intervention acceptée.'
            );

        } catch (Throwable $e) {
            return $this->legacyExceptionResponse(
                $request,
                $alerte,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROUTE LEGACY : START
    |--------------------------------------------------------------------------
    */

    public function start($id)
    {
        $request =
            request();

        $user =
            $request->user();

        if (!$user->isAmbulancier()) {
            return $this->errorResponse(
                $request,
                'Seuls les ambulanciers peuvent démarrer une intervention.',
                403
            );
        }

        $alerte =
            Alerte::findOrFail(
                $id
            );

        $intervention =
            $this->trouverInterventionActive(
                $alerte,
                $user
            );

        if (!$intervention) {
            return $this->errorResponse(
                $request,
                'Aucune intervention active trouvée.',
                422
            );
        }

        try {
            $intervention =
                $this
                    ->interventionService
                    ->demarrer(
                        $intervention,
                        $user
                    );

            return $this->legacySuccessResponse(
                $request,
                $alerte,
                $intervention,
                'Ambulance en route vers l’intervention.'
            );

        } catch (Throwable $e) {
            return $this->legacyExceptionResponse(
                $request,
                $alerte,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROUTE LEGACY : ARRIVE
    |--------------------------------------------------------------------------
    */

    public function arrive($id)
    {
        $request =
            request();

        $user =
            $request->user();

        if (!$user->isAmbulancier()) {
            return $this->errorResponse(
                $request,
                'Seuls les ambulanciers peuvent effectuer cette action.',
                403
            );
        }

        $alerte =
            Alerte::findOrFail(
                $id
            );

        $intervention =
            $this->trouverInterventionActive(
                $alerte,
                $user
            );

        if (!$intervention) {
            return $this->errorResponse(
                $request,
                'Aucune intervention active trouvée.',
                422
            );
        }

        try {
            $intervention =
                $this
                    ->interventionService
                    ->arriverSurPlace(
                        $intervention,
                        $user
                    );

            return $this->legacySuccessResponse(
                $request,
                $alerte,
                $intervention,
                'Arrivée sur place enregistrée.'
            );

        } catch (Throwable $e) {
            return $this->legacyExceptionResponse(
                $request,
                $alerte,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROUTE LEGACY : UPDATE STATUT
    |--------------------------------------------------------------------------
    */

    public function updateStatut(
        Request $request,
        $id
    ) {
        $user =
            $request->user();

        if (
            !$user->isAmbulancier()
            &&
            !$user->isAdmin()
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Accès non autorisé.',
            ], 403);
        }

        $alerte =
            Alerte::findOrFail(
                $id
            );

        $statut =
            $request->input(
                'statut'
            );

        try {
            if ($statut === 'annulee') {
                return $this->annulerDepuisAlerte(
                    $request,
                    $alerte
                );
            }

            if (!$user->isAmbulancier()) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        'Cette transition doit être effectuée par l’ambulancier affecté.',
                ], 403);
            }

            $intervention =
                $this->trouverInterventionActive(
                    $alerte,
                    $user
                );

            if (!$intervention) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        'Aucune intervention active trouvée.',
                ], 422);
            }

            $intervention =
                match ($statut) {
                    'recue' =>
                        $this
                            ->interventionService
                            ->accepter(
                                $intervention,
                                $user
                            ),

                    'en_route' =>
                        $this
                            ->interventionService
                            ->demarrer(
                                $intervention,
                                $user
                            ),

                    'arrivee' =>
                        $this
                            ->interventionService
                            ->arriverSurPlace(
                                $intervention,
                                $user
                            ),

                    'terminee' =>
                        $this
                            ->interventionService
                            ->terminer(
                                $intervention,
                                $user
                            ),

                    default =>
                        throw new RuntimeException(
                            'Statut non pris en charge par le workflow V2.'
                        ),
                };

            return response()->json([
                'success' =>
                    true,

                'data' =>
    (new InterventionResource(
        $intervention
    ))->resolve(
        $request
    ),
            ]);

        } catch (Throwable $e) {
            Log::warning(
                'Erreur route legacy updateStatut',
                [
                    'alerte_id' =>
                        $alerte->id,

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
                    'La transition demandée ne peut pas être effectuée.',
            ], 422);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROUTE LEGACY : COMPLETE
    |--------------------------------------------------------------------------
    */

    public function complete($id)
    {
        $request =
            request();

        $user =
            $request->user();

        if (!$user->isAmbulancier()) {
            return $this->errorResponse(
                $request,
                'Seuls les ambulanciers peuvent terminer une intervention.',
                403
            );
        }

        $alerte =
            Alerte::findOrFail(
                $id
            );

        $intervention =
            $this->trouverInterventionActive(
                $alerte,
                $user
            );

        if (!$intervention) {
            return $this->errorResponse(
                $request,
                'Aucune intervention active trouvée.',
                422
            );
        }

        try {
            $intervention =
                $this
                    ->interventionService
                    ->terminer(
                        $intervention,
                        $user
                    );

            return $this->legacySuccessResponse(
                $request,
                $alerte,
                $intervention,
                'Intervention terminée avec succès.'
            );

        } catch (Throwable $e) {
            return $this->legacyExceptionResponse(
                $request,
                $alerte,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULER UNE ALERTE
    |--------------------------------------------------------------------------
    */

    public function cancel(
        $id,
        Request $request
    ) {
        $validator =
            Validator::make(
                $request->all(),
                [
                    'motif' =>
                        'nullable|string|max:1000',

                    'commentaire' =>
                        'nullable|string|max:1000',
                ]
            );

        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator->errors()
            );
        }

        $alerte =
            Alerte::findOrFail(
                $id
            );

        return $this->annulerDepuisAlerte(
            $request,
            $alerte
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VISIBILITÉ
    |--------------------------------------------------------------------------
    */

    private function appliquerVisibilite(
        Builder $query,
        User $user
    ): Builder {
        /*
         * Administrateur.
         */
        if ($user->isAdmin()) {
            return $query;
        }

        /*
         * Étudiant.
         */
        if ($user->isEtudiant()) {
            if (!$user->etudiant) {
                return $query->whereRaw(
                    '1 = 0'
                );
            }

            $etudiantId =
                $user
                    ->etudiant
                    ->id;

            return $query->where(
                function ($query) use (
                    $user,
                    $etudiantId
                ) {
                    $query
                        ->where(
                            'demandeur_user_id',
                            $user->id
                        )
                        ->orWhere(
                            'victime_etudiant_id',
                            $etudiantId
                        )
                        ->orWhere(
                            function ($query) use ($etudiantId) {
                                $query
                                    ->whereNull(
                                        'victime_etudiant_id'
                                    )
                                    ->where(
                                        'etudiant_id',
                                        $etudiantId
                                    );
                            }
                        );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBULANCIER
        |--------------------------------------------------------------------------
        |
        | Alerte encore active :
        | uniquement si une intervention ACTIVE lui appartient.
        |
        | Alerte terminée/annulée :
        | accès historique uniquement s'il a réellement participé.
        |
        */

        if ($user->isAmbulancier()) {
            return $query->where(
                function (Builder $scope) use ($user) {
                    /*
                     * Workflow actif.
                     */
                    $scope->where(
                        function (Builder $activeQuery) use ($user) {
                            $activeQuery
                                ->where(
                                    function (Builder $statusQuery) {
                                        $statusQuery
                                            ->where(
                                                function (Builder $v2Query) {
                                                    $v2Query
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
                                            ->orWhere(
                                                function (Builder $v1Query) {
                                                    $v1Query
                                                        ->whereNull(
                                                            'statut_v2'
                                                        )
                                                        ->whereNotIn(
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
                    )

                    /*
                     * Historique.
                     */
                    ->orWhere(
                        function (Builder $historiqueQuery) use ($user) {
                            $historiqueQuery
                                ->where(
                                    function (Builder $statusQuery) {
                                        $statusQuery
                                            ->whereIn(
                                                'statut_v2',
                                                [
                                                    'cloturee',
                                                    'annulee',
                                                ]
                                            )
                                            ->orWhere(
                                                function (Builder $v1Query) {
                                                    $v1Query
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
                                    function ($query) use ($user) {
                                        $query->where(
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

        return $query->whereRaw(
            '1 = 0'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFIER L'ACCÈS À UNE ALERTE
    |--------------------------------------------------------------------------
    */

    private function utilisateurPeutVoirAlerte(
        User $user,
        Alerte $alerte
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEtudiant()) {
            if (!$user->etudiant) {
                return false;
            }

            $etudiantId =
                (int) $user
                    ->etudiant
                    ->id;

            if (
                (int) $alerte->demandeur_user_id
                === (int) $user->id
            ) {
                return true;
            }

            if (
                (int) $alerte->victime_etudiant_id
                === $etudiantId
            ) {
                return true;
            }

            return
                !$alerte->victime_etudiant_id
                &&
                (int) $alerte->etudiant_id
                    === $etudiantId;
        }

        if ($user->isAmbulancier()) {
            /*
             * Historique clôturé :
             * accès uniquement à une alerte sur laquelle
             * cet ambulancier a réellement travaillé.
             */
            if ($this->alerteEstHistorique($alerte)) {
                return $alerte
                    ->interventions()
                    ->where(
                        'ambulancier_user_id',
                        $user->id
                    )
                    ->exists();
            }

            /*
             * Alerte encore active :
             * ancienne intervention refusée/annulée
             * ne donne plus aucun accès.
             */
            return $alerte
                ->interventions()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->exists();
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATION D'ANNULATION
    |--------------------------------------------------------------------------
    |
    | Voir une alerte et annuler une alerte sont deux droits différents.
    |
    | Étudiant :
    | uniquement le demandeur de l'alerte.
    |
    | Administrateur :
    | autorisé.
    |
    */

    private function utilisateurPeutAnnulerAlerte(
        User $user,
        Alerte $alerte
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isEtudiant()) {
            return
                (int) $alerte->demandeur_user_id
                ===
                (int) $user->id;
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTERMINER SI UNE ALERTE EST HISTORIQUE
    |--------------------------------------------------------------------------
    */

    private function alerteEstHistorique(
        Alerte $alerte
    ): bool {
        if ($alerte->statut_v2 !== null) {
            return in_array(
                $alerte->statut_v2,
                [
                    'cloturee',
                    'annulee',
                ],
                true
            );
        }

        return in_array(
            $alerte->statut,
            [
                'terminee',
                'annulee',
            ],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILTRE NIVEAU D'URGENCE
    |--------------------------------------------------------------------------
    */

    private function appliquerFiltreNiveauUrgence(
        Builder $query,
        string $niveau
    ): Builder {
        if (
            !in_array(
                $niveau,
                [
                    'normale',
                    'elevee',
                    'critique',
                ],
                true
            )
        ) {
            return $query->whereRaw(
                '1 = 0'
            );
        }

        return $query->where(
            function ($query) use ($niveau) {
                $query->where(
                    'niveau_evalue',
                    $niveau
                );

                $query->orWhere(
                    function ($query) use ($niveau) {
                        $query
                            ->whereNull(
                                'niveau_evalue'
                            )
                            ->where(
                                'niveau_signale',
                                $niveau
                            );
                    }
                );

                $query->orWhere(
                    function ($query) use ($niveau) {
                        $query
                            ->whereNull(
                                'niveau_evalue'
                            )
                            ->whereNull(
                                'niveau_signale'
                            )
                            ->where(
                                'niveau_urgence',
                                $niveau
                            );
                    }
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RÉSOUDRE LA VICTIME
    |--------------------------------------------------------------------------
    */

    private function resoudreEtudiantVictime(
        Request $request,
        User $user
    ): ?Etudiant {
        if ($user->isEtudiant()) {
            if (!$user->etudiant) {
                $nameParts =
                    preg_split(
                        '/\s+/',
                        trim(
                            $user->name
                        ),
                        2
                    );

                $prenom =
                    $nameParts[0]
                    ??
                    'Étudiant';

                $nom =
                    $nameParts[1]
                    ??
                    'Inconnu';

                $etudiant =
                    Etudiant::create([
                        'user_id' =>
                            $user->id,

                        'nom' =>
                            mb_strtoupper(
                                $nom
                            ),

                        'prenom' =>
                            ucfirst(
                                $prenom
                            ),

                        'code_permanent' =>
                            'AUTO'
                            . $user->id,

                        'telephone' =>
                            $user->telephone,

                        'email' =>
                            $user->email,
                    ]);

                $user->setRelation(
                    'etudiant',
                    $etudiant
                );
            }

            return $user
                ->etudiant;
        }

        if (
            $user->isAdmin()
            &&
            $request->filled(
                'etudiant_id'
            )
        ) {
            return Etudiant::find(
                $request->input(
                    'etudiant_id'
                )
            );
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | TYPE DE VICTIME
    |--------------------------------------------------------------------------
    */

    private function determinerTypeVictime(
        User $demandeur,
        Etudiant $victime
    ): string {
        if (
            $demandeur->isEtudiant()
            &&
            (int) $demandeur->id
            ===
            (int) $victime->user_id
        ) {
            return 'soi_meme';
        }

        return 'autre_etudiant';
    }

    /*
    |--------------------------------------------------------------------------
    | TROUVER UNE INTERVENTION ACTIVE
    |--------------------------------------------------------------------------
    */

    private function trouverInterventionActive(
        Alerte $alerte,
        ?User $ambulancier = null
    ): ?Intervention {
        $query =
            $alerte
                ->interventions()
                ->actives();

        if ($ambulancier) {
            $query->where(
                'ambulancier_user_id',
                $ambulancier->id
            );
        }

        return $query
            ->latest(
                'affectee_at'
            )
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULATION V2
    |--------------------------------------------------------------------------
    */

    private function annulerDepuisAlerte(
        Request $request,
        Alerte $alerte
    ) {
        $user =
            $request->user();

        $intervention =
            null;

        /*
        |--------------------------------------------------------------------------
        | ÉTUDIANT
        |--------------------------------------------------------------------------
        */

        if ($user->isEtudiant()) {
            if (
                !$this->utilisateurPeutAnnulerAlerte(
                    $user,
                    $alerte
                )
            ) {
                return $this->errorResponse(
                    $request,
                    'Vous ne pouvez pas annuler cette alerte.',
                    403
                );
            }

            $intervention =
                $this->trouverInterventionActive(
                    $alerte
                );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBULANCIER — LEGACY UNIQUEMENT
        |--------------------------------------------------------------------------
        */

        elseif ($user->isAmbulancier()) {
            $intervention =
                $this->trouverInterventionActive(
                    $alerte,
                    $user
                );

            if (!$intervention) {
                return $this->errorResponse(
                    $request,
                    'Aucune intervention active de cette alerte ne vous est affectée.',
                    403
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRATEUR
        |--------------------------------------------------------------------------
        */

        elseif ($user->isAdmin()) {
            $intervention =
                $this->trouverInterventionActive(
                    $alerte
                );
        }

        else {
            return $this->errorResponse(
                $request,
                'Accès non autorisé.',
                403
            );
        }

        $motif =
            trim(
                (string)
                $request->input(
                    'commentaire',
                    $request->input(
                        'motif',
                        'Annulation demandée par l’utilisateur.'
                    )
                )
            );

        if ($motif === '') {
            $motif =
                'Annulation demandée par l’utilisateur.';
        }

        /*
         * Défense en profondeur pour les anciens appels legacy.
         */
        $motif =
            mb_substr(
                $motif,
                0,
                1000
            );

        try {
            if ($intervention) {
                $this
                    ->interventionService
                    ->annuler(
                        $intervention,
                        $user,
                        $motif
                    );

                $alerte
                    ->refresh();

            } else {
                if (
                    !$this
                        ->alerteWorkflowService
                        ->peutTransitionner(
                            $alerte,
                            'annulee'
                        )
                ) {
                    throw new RuntimeException(
                        'Cette alerte ne peut plus être annulée.'
                    );
                }

                $alerte =
                    $this
                        ->alerteWorkflowService
                        ->transitionner(
                            $alerte,
                            'annulee'
                        )
                        ->refresh();

                $this->broadcastAlerteDirecte(
                    $alerte
                );
            }

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Alerte annulée.',

                    'data' =>
    (new AlerteResource(
        $alerte->refresh()
    ))->resolve(
        $request
    ),
                ]);
            }

            return redirect()
                ->route(
                    'alertes.index'
                )
                ->with(
                    'success',
                    'Alerte #'
                    . $alerte->id
                    . ' annulée.'
                );

        } catch (Throwable $e) {
            Log::warning(
                'Erreur annulation alerte',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->errorResponse(
                $request,
                'Cette alerte ne peut pas être annulée dans son état actuel.',
                422
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYEN DE RÉPONSE
    |--------------------------------------------------------------------------
    */

    private function calculerTempsMoyenReponseV2(
        Builder $query
    ): ?float {
        $alertes =
            $query
                ->with([
                    'interventions' => function ($query) {
                        $query
                            ->whereNotNull(
                                'affectee_at'
                            )
                            ->orderBy(
                                'affectee_at'
                            );
                    },
                ])
                ->get([
                    'id',
                    'date_heure',
                ]);

        if ($alertes->isEmpty()) {
            return null;
        }

        $dureesSecondes =
            $alertes
                ->map(
                    function (
                        Alerte $alerte
                    ) {
                        $premiereIntervention =
                            $alerte
                                ->interventions
                                ->first();

                        if (
                            !$premiereIntervention
                            ||
                            !$premiereIntervention
                                ->affectee_at
                            ||
                            !$alerte
                                ->date_heure
                        ) {
                            return null;
                        }

                        return $alerte
                            ->date_heure
                            ->diffInSeconds(
                                $premiereIntervention
                                    ->affectee_at
                            );
                    }
                )
                ->filter(
                    fn ($value) =>
                        $value !== null
                );

        if ($dureesSecondes->isEmpty()) {
            return null;
        }

        return round(
            $dureesSecondes
                ->average()
            / 60,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYEN D'INTERVENTION
    |--------------------------------------------------------------------------
    */

    private function calculerTempsMoyenInterventionV2(
        Builder $query
    ): ?float {
        $alertes =
            $query
                ->where(
                    'statut_v2',
                    'cloturee'
                )
                ->with([
                    'interventions' => function ($query) {
                        $query
                            ->where(
                                'statut',
                                Intervention::STATUT_TERMINEE
                            )
                            ->whereNotNull(
                                'terminee_at'
                            )
                            ->orderByDesc(
                                'terminee_at'
                            );
                    },
                ])
                ->get([
                    'id',
                    'date_heure',
                ]);

        if ($alertes->isEmpty()) {
            return null;
        }

        $dureesSecondes =
            $alertes
                ->map(
                    function (
                        Alerte $alerte
                    ) {
                        $interventionTerminee =
                            $alerte
                                ->interventions
                                ->first();

                        if (
                            !$interventionTerminee
                            ||
                            !$interventionTerminee
                                ->terminee_at
                            ||
                            !$alerte
                                ->date_heure
                        ) {
                            return null;
                        }

                        return $alerte
                            ->date_heure
                            ->diffInSeconds(
                                $interventionTerminee
                                    ->terminee_at
                            );
                    }
                )
                ->filter(
                    fn ($value) =>
                        $value !== null
                );

        if ($dureesSecondes->isEmpty()) {
            return null;
        }

        return round(
            $dureesSecondes
                ->average()
            / 60,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RÉFÉRENCE ALERTE
    |--------------------------------------------------------------------------
    */

    private function genererReferenceAlerte(): string
    {
        do {
            $reference =
                'ALT-'
                . now()->format(
                    'Ymd'
                )
                . '-'
                . strtoupper(
                    substr(
                        bin2hex(
                            random_bytes(4)
                        ),
                        0,
                        8
                    )
                );

        } while (
            Alerte::query()
                ->where(
                    'reference',
                    $reference
                )
                ->exists()
        );

        return $reference;
    }

    /*
    |--------------------------------------------------------------------------
    | BROADCAST NOUVELLE ALERTE
    |--------------------------------------------------------------------------
    */

    private function broadcastNouvelleAlerte(
        Alerte $alerte,
        User $user
    ): void {
        try {
            broadcast(
                new NouvelleAlerteEvent(
                    $alerte
                )
            );

        } catch (Throwable $e) {
            Log::warning(
                'Broadcast nouvelle alerte impossible',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'user_id' =>
                        $user->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | BROADCAST DIRECT
    |--------------------------------------------------------------------------
    */

    private function broadcastAlerteDirecte(
        Alerte $alerte
    ): void {
        try {
            broadcast(
                new StatutAlerteChangeEvent(
                    $alerte
                        ->refresh()
                )
            );

        } catch (Throwable $e) {
            Log::warning(
                'Broadcast direct statut alerte impossible',
                [
                    'alerte_id' =>
                        $alerte->id,

                    'statut_v2' =>
                        $alerte->statut_v2,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LEGACY SUCCESS
    |--------------------------------------------------------------------------
    */

    private function legacySuccessResponse(
        Request $request,
        Alerte $alerte,
        Intervention $intervention,
        string $message
    ) {
        $alerte
            ->refresh();

        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    true,

                'message' =>
                    $message,

                'data' =>
    (new InterventionResource(
        $intervention
    ))->resolve(
        $request
    ),
            ]);
        }

        return redirect()
            ->route(
                'alertes.show',
                $alerte->id
            )
            ->with(
                'success',
                $message
            );
    }

    /*
    |--------------------------------------------------------------------------
    | LEGACY EXCEPTION
    |--------------------------------------------------------------------------
    */

    private function legacyExceptionResponse(
        Request $request,
        Alerte $alerte,
        Throwable $e
    ) {
        Log::warning(
            'Erreur route legacy alerte',
            [
                'alerte_id' =>
                    $alerte->id,

                'user_id' =>
                    $request
                        ->user()
                        ?->id,

                'error' =>
                    $e->getMessage(),
            ]
        );

        return $this->errorResponse(
            $request,
            'L’action demandée ne peut pas être effectuée.',
            422
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ERROR RESPONSE
    |--------------------------------------------------------------------------
    */

    private function errorResponse(
        Request $request,
        string $message,
        int $status = 422
    ) {
        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    $message,
            ], $status);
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
    | DÉTECTION JSON / API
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