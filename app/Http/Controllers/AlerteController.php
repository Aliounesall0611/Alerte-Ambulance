<?php

namespace App\Http\Controllers;

use App\Events\NouvelleAlerteEvent;
use App\Events\StatutAlerteChangeEvent;
use App\Models\Alerte;
use App\Models\Etudiant;
use App\Models\Intervention;
use App\Models\User;
use App\Services\AlerteWorkflowService;
use App\Services\DispatchService;
use App\Services\InterventionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class AlerteController extends Controller
{
    public function __construct(
        protected AlerteWorkflowService $alerteWorkflowService,
        protected DispatchService $dispatchService,
        protected InterventionService $interventionService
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

        $query = Alerte::query()
            ->with([
                /*
                 * Compatibilité / données victime.
                 */
                'etudiant.user',

                /*
                 * V2.
                 */
                'demandeur',
                'victimeEtudiant.user',

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                        ])
                        ->latest('affectee_at');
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
                $request->input('niveau_urgence')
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

        $alertes = $query
            ->orderByDesc('date_heure')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        |
        | Elles respectent la visibilité de l'utilisateur.
        |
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
        $user = auth()->user();

        if (
            !$user
            || (
                !$user->isEtudiant()
                && !$user->isAdmin()
            )
        ) {
            abort(
                403,
                'Vous n’êtes pas autorisé à créer une alerte.'
            );
        }

        /*
         * V2 :
         *
         * AUCUNE ambulance n'est envoyée à la vue.
         *
         * L'étudiant ne choisit plus son ambulance.
         *
         * DispatchService s'occupe entièrement
         * de l'affectation.
         */

        $etudiants = null;

        if ($user->isAdmin()) {
            $etudiants = Etudiant::query()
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
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $validator = Validator::make(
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

                'niveau_urgence' =>
                    'sometimes|in:normale,elevee,critique',

                'type_urgence' =>
                    'nullable|string|max:50',

                'telephone_contact' =>
                    'nullable|string|max:20',

                'point_rdv' =>
                    'nullable|string|max:255',

                /*
                 * Administrateur uniquement.
                 */
                'etudiant_id' =>
                    'nullable|exists:etudiants,id',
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
            !$user->isEtudiant()
            && !$user->isAdmin()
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
            | 1. DÉTERMINER LA VICTIME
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
            | 2. LIMITER LES ALERTES ACTIVES D'UN ÉTUDIANT
            |--------------------------------------------------------------------------
            */

            if ($user->isEtudiant()) {
                $alertesActives =
                    Alerte::query()
                        ->where(function ($query) use (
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
                        })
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
            | 3. CRÉER L'ALERTE
            |--------------------------------------------------------------------------
            */

            $alerte = DB::transaction(
                function () use (
                    $request,
                    $user,
                    $etudiant
                ) {
                    $niveauSignale =
                        $request->input(
                            'niveau_urgence',
                            'normale'
                        );

                    $alerte =
                        Alerte::create([
                            /*
                             * Compatibilité structure historique.
                             */
                            'etudiant_id' =>
                                $etudiant->id,

                            /*
                             * V2.
                             */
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

                            /*
                             * Localisation.
                             */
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

                            /*
                             * Données médicales.
                             */
                            'description_etat' =>
                                $request->input(
                                    'description_etat'
                                ),

                            'premiers_soins' =>
                                $request->input(
                                    'premiers_soins'
                                ),

                            /*
                             * Niveau V1.
                             */
                            'niveau_urgence' =>
                                $niveauSignale,

                            /*
                             * Niveau V2 signalé
                             * par le demandeur.
                             */
                            'niveau_signale' =>
                                $niveauSignale,

                            /*
                             * Workflow.
                             */
                            'statut' =>
                                'envoyee',

                            'statut_v2' =>
                                'soumise',

                            /*
                             * Contact.
                             */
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

                            /*
                             * Date.
                             */
                            'date_heure' =>
                                now(),

                            /*
                             * IMPORTANT V2 :
                             *
                             * L'ambulance n'est jamais choisie
                             * pendant la création.
                             */
                            'ambulance_id' =>
                                null,

                            'prise_en_charge_par' =>
                                null,
                        ]);

                    /*
                     * soumise -> validee
                     */
                    $alerte =
                        $this
                            ->alerteWorkflowService
                            ->transitionner(
                                $alerte,
                                'validee'
                            );

                    return $alerte->refresh();
                },
                attempts: 3
            );

            /*
            |--------------------------------------------------------------------------
            | 4. SIGNALER LA NOUVELLE ALERTE
            |--------------------------------------------------------------------------
            |
            | NouvelleAlerteEvent est l'événement correspondant
            | à la CRÉATION.
            |
            | Il est volontairement envoyé avant le dispatch.
            |
            */

            $this->broadcastNouvelleAlerte(
                $alerte,
                $user
            );

            /*
            |--------------------------------------------------------------------------
            | 5. DISPATCH AUTOMATIQUE
            |--------------------------------------------------------------------------
            |
            | IMPORTANT :
            |
            | DispatchService gère désormais lui-même :
            |
            | - affectation ;
            | - notifications DB ;
            | - changement d'état ;
            | - broadcast Pusher ;
            | - attente de ressource.
            |
            | Le controller NE rebroadcast donc PLUS
            | StatutAlerteChangeEvent ici.
            |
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
                /*
                 * Une erreur du dispatch ne doit jamais
                 * supprimer l'alerte déjà créée.
                 */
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

                /*
                 * Cas de concurrence :
                 *
                 * une autre requête a éventuellement
                 * réussi le dispatch.
                 */
                $intervention =
                    $alerte
                        ->interventions()
                        ->actives()
                        ->latest('affectee_at')
                        ->first();
            }

            /*
            |--------------------------------------------------------------------------
            | 6. RECHARGER L'ÉTAT FINAL
            |--------------------------------------------------------------------------
            */

            $alerte->refresh();

            $alerte->load([
                'etudiant.user',
                'demandeur',
                'victimeEtudiant.user',

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                        ])
                        ->latest('affectee_at');
                },
            ]);

            /*
             * Si une intervention active existe après un
             * éventuel conflit concurrent, la récupérer.
             */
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
            | 7. MESSAGE UTILISATEUR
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
            | 8. RÉPONSE
            |--------------------------------------------------------------------------
            */

            if (
                $request->expectsJson()
                || $request->is('api/*')
            ) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        $message,

                    'data' =>
                        $alerte,

                    'intervention' =>
                        $intervention,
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

                    'trace' =>
                        $e->getTraceAsString(),
                ]
            );

            if (
                $request->expectsJson()
                || $request->is('api/*')
            ) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        'Une erreur est survenue lors de la création de l’alerte.',
                ], 500);
            }

            return back()
                ->withErrors([
                    'error' =>
                        'Une erreur est survenue lors de la création de l’alerte.',
                ])
                ->withInput();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER UNE ALERTE
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $alerte =
            Alerte::query()
                ->with([
                    'etudiant.user',
                    'demandeur',
                    'victimeEtudiant.user',

                    /*
                     * Historique alerte V1.
                     */
                    'historique' => function ($query) {
                        $query
                            ->with('utilisateur')
                            ->latest();
                    },

                    /*
                     * Interventions V2.
                     */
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
                            ->latest('affectee_at');
                    },
                ])
                ->findOrFail($id);

        $user =
            auth()->user();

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
         * Intervention actuellement active.
         */
        $interventionActive =
            $alerte
                ->interventions
                ->first(
                    fn (Intervention $intervention) =>
                        $intervention->estActive()
                );

        /*
         * Intervention la plus récente,
         * même si refusée, terminée ou annulée.
         */
        $derniereIntervention =
            $alerte
                ->interventions
                ->first();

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

                    'interventions' => function ($query) {
                        $query
                            ->with([
                                'ambulance',
                                'ambulancier',
                            ])
                            ->actives()
                            ->latest('affectee_at');
                    },
                ]);

        /*
         * Sécurité par rôle.
         */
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

        if (
            $request->expectsJson()
            || $request->is('api/*')
        ) {
            return response()->json([
                'success' =>
                    true,

                'data' =>
                    $alertes,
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

                    'interventions' => function ($query) {
                        $query
                            ->with([
                                'ambulance',
                                'ambulancier',
                            ])
                            ->latest('affectee_at');
                    },
                ]);

        /*
         * Toujours filtrer la visibilité en premier.
         */
        $this->appliquerVisibilite(
            $query,
            $user
        );

        /*
         * V2.
         */
        if ($request->filled('statut_v2')) {
            $query->where(
                'statut_v2',
                $request->input('statut_v2')
            );
        }

        /*
         * Compatibilité V1.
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
                $request->input(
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

        return view(
            'alertes.historique',
            compact(
                'alertes'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES ALERTES
    |--------------------------------------------------------------------------
    */

    public function statistiques(Request $request)
    {
        $user =
            $request->user();

        $query =
            Alerte::query();

        /*
         * Les statistiques sont elles aussi
         * limitées aux données accessibles.
         */
        $this->appliquerVisibilite(
            $query,
            $user
        );

        if ($request->filled('debut')) {
            $query->whereDate(
                'date_heure',
                '>=',
                $request->input('debut')
            );
        }

        if ($request->filled('fin')) {
            $query->whereDate(
                'date_heure',
                '<=',
                $request->input('fin')
            );
        }

        $stats = [
            /*
             * Total.
             */
            'total' =>
                (clone $query)
                    ->count(),

            /*
             * Statuts V2.
             */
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

            /*
             * Compatibilité V1.
             */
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

            /*
             * Niveau effectif :
             *
             * niveau_evalue > niveau_signale > niveau_urgence.
             */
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

            /*
             * Calculs V2 sur interventions.
             */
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
            Alerte::findOrFail($id);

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
                ->latest('affectee_at')
                ->first();

        if (!$intervention) {
            return $this->errorResponse(
                $request,
                'Aucune intervention en attente d’acceptation ne vous est affectée pour cette alerte.',
                422
            );
        }

        try {
            /*
             * InterventionService gère :
             *
             * - transaction ;
             * - notification ;
             * - audit ;
             * - Pusher.
             */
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
            Alerte::findOrFail($id);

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
            Alerte::findOrFail($id);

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
            && !$user->isAdmin()
        ) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Accès non autorisé.',
            ], 403);
        }

        $alerte =
            Alerte::findOrFail($id);

        $statut =
            $request->input('statut');

        try {
            /*
             * Annulation.
             */
            if ($statut === 'annulee') {
                return $this->annulerDepuisAlerte(
                    $request,
                    $alerte
                );
            }

            /*
             * Les transitions opérationnelles
             * appartiennent à l'ambulancier affecté.
             */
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

            /*
             * InterventionService diffuse lui-même
             * les changements en temps réel.
             */
            $intervention = match ($statut) {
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

            /*
             * PAS de broadcast ici.
             *
             * Sinon chaque action serait envoyée deux fois.
             */

            return response()->json([
                'success' =>
                    true,

                'data' =>
                    $intervention,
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
                    $e->getMessage(),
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
            Alerte::findOrFail($id);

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
        $alerte =
            Alerte::findOrFail($id);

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
         * Administrateur :
         * accès complet.
         */
        if ($user->isAdmin()) {
            return $query;
        }

        /*
         * Étudiant :
         *
         * - alerte créée par lui ;
         * - ou alerte créée pour lui par un administrateur.
         */
        if ($user->isEtudiant()) {
            if (!$user->etudiant) {
                return $query->whereRaw(
                    '1 = 0'
                );
            }

            $etudiantId =
                $user->etudiant->id;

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
                        );
                }
            );
        }

        /*
         * Ambulancier :
         *
         * uniquement les alertes associées
         * à ses interventions.
         */
        if ($user->isAmbulancier()) {
            return $query->whereHas(
                'interventions',
                function ($query) use (
                    $user
                ) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );
        }

        /*
         * Aucun autre rôle.
         */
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

            return
                (int) $alerte->demandeur_user_id
                    === (int) $user->id

                ||

                (int) $alerte->victime_etudiant_id
                    === (int) $user->etudiant->id;
        }

        if ($user->isAmbulancier()) {
            return $alerte
                ->interventions()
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
    | FILTRE NIVEAU D'URGENCE
    |--------------------------------------------------------------------------
    */

    private function appliquerFiltreNiveauUrgence(
        Builder $query,
        string $niveau
    ): Builder {
        return $query->where(
            function ($query) use (
                $niveau
            ) {
                /*
                 * Niveau évalué prioritaire.
                 */
                $query->where(
                    'niveau_evalue',
                    $niveau
                );

                /*
                 * Sinon niveau signalé.
                 */
                $query->orWhere(
                    function ($query) use (
                        $niveau
                    ) {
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

                /*
                 * Compatibilité anciennes alertes :
                 * ni niveau évalué ni niveau signalé.
                 */
                $query->orWhere(
                    function ($query) use (
                        $niveau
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
        /*
         * Étudiant connecté :
         * sa propre fiche étudiant.
         */
        if ($user->isEtudiant()) {
            /*
             * Compatibilité avec les anciens comptes
             * ne possédant pas encore de fiche étudiant.
             */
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
                    ?? 'Étudiant';

                $nom =
                    $nameParts[1]
                    ?? 'Inconnu';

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

            return $user->etudiant;
        }

        /*
         * Administrateur :
         * étudiant sélectionné explicitement.
         */
        if (
            $user->isAdmin()
            && $request->filled(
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
            ->latest('affectee_at')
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
                !$this->utilisateurPeutVoirAlerte(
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
        | AMBULANCIER
        |--------------------------------------------------------------------------
        |
        | IMPORTANT :
        |
        | uniquement SON intervention active.
        |
        | Un ambulancier ayant refusé précédemment
        | ne peut donc pas annuler l'intervention
        | réaffectée à quelqu'un d'autre.
        |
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

        /*
        |--------------------------------------------------------------------------
        | MOTIF
        |--------------------------------------------------------------------------
        */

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

        try {
            /*
            |--------------------------------------------------------------------------
            | INTERVENTION EXISTANTE
            |--------------------------------------------------------------------------
            |
            | InterventionService prend alors en charge :
            |
            | - intervention ;
            | - ambulance ;
            | - alerte ;
            | - notification ;
            | - audit ;
            | - Pusher.
            |
            */

            if ($intervention) {
                $this
                    ->interventionService
                    ->annuler(
                        $intervention,
                        $user,
                        $motif
                    );

                $alerte->refresh();
            }

            /*
            |--------------------------------------------------------------------------
            | AUCUNE INTERVENTION
            |--------------------------------------------------------------------------
            |
            | L'alerte peut être annulée directement.
            |
            */

            else {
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

                /*
                 * Ici uniquement, aucune InterventionService
                 * n'a pu diffuser l'événement.
                 *
                 * Le Controller doit donc diffuser
                 * l'annulation directe de l'alerte.
                 */
                $this->broadcastAlerteDirecte(
                    $alerte
                );
            }

            /*
            |--------------------------------------------------------------------------
            | RÉPONSE
            |--------------------------------------------------------------------------
            */

            if (
                $request->expectsJson()
                || $request->is('api/*')
            ) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Alerte annulée.',

                    'data' =>
                        $alerte->refresh(),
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
                $e->getMessage(),
                422
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYEN DE RÉPONSE V2
    |--------------------------------------------------------------------------
    |
    | Création de l'alerte ->
    | première affectation d'une ambulance.
    |
    | On utilise interventions.affectee_at
    | plutôt qu'un ancien champ de l'alerte.
    |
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
                            || !$premiereIntervention
                                ->affectee_at
                            || !$alerte->date_heure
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
            $dureesSecondes->average()
            / 60,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TEMPS MOYEN D'INTERVENTION V2
    |--------------------------------------------------------------------------
    |
    | Création de l'alerte ->
    | fin de l'intervention terminée.
    |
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
                            || !$interventionTerminee
                                ->terminee_at
                            || !$alerte->date_heure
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
            $dureesSecondes->average()
            / 60,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GÉNÉRATION RÉFÉRENCE ALERTE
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
    | BROADCAST : NOUVELLE ALERTE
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
            /*
             * Pusher ne doit jamais empêcher
             * l'enregistrement d'une urgence.
             */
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
    | BROADCAST DIRECT D'UNE ALERTE
    |--------------------------------------------------------------------------
    |
    | À utiliser UNIQUEMENT lorsqu'aucun service d'intervention
    | n'a déjà diffusé l'événement.
    |
    | Exemple :
    |
    | alerte annulée avant qu'une intervention existe.
    |
    */

    private function broadcastAlerteDirecte(
        Alerte $alerte
    ): void {
        try {
            broadcast(
                new StatutAlerteChangeEvent(
                    $alerte->refresh()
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
    | RÉPONSE LEGACY RÉUSSIE
    |--------------------------------------------------------------------------
    */

    private function legacySuccessResponse(
        Request $request,
        Alerte $alerte,
        Intervention $intervention,
        string $message
    ) {
        /*
         * IMPORTANT :
         *
         * AUCUN broadcast ici.
         *
         * InterventionService vient déjà de diffuser
         * la transition.
         */

        $alerte->refresh();

        if (
            $request->expectsJson()
            || $request->is('api/*')
        ) {
            return response()->json([
                'success' =>
                    true,

                'message' =>
                    $message,

                'data' =>
                    $intervention,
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
    | ERREUR LEGACY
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
                    $request->user()?->id,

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

    /*
    |--------------------------------------------------------------------------
    | RÉPONSE D'ERREUR
    |--------------------------------------------------------------------------
    */

    private function errorResponse(
        Request $request,
        string $message,
        int $status = 422
    ) {
        if (
            $request->expectsJson()
            || $request->is('api/*')
        ) {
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
    | RÉPONSE VALIDATION
    |--------------------------------------------------------------------------
    */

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
