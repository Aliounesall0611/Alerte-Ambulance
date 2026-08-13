<?php

namespace App\Http\Controllers;

use App\Events\NouvelleAlerteEvent;
use App\Events\StatutAlerteChangeEvent;
use App\Models\Alerte;
use App\Models\Ambulance;
use App\Models\Etudiant;
use App\Models\Intervention;
use App\Models\User;
use App\Services\AlerteWorkflowService;
use App\Services\DispatchService;
use App\Services\InterventionService;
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
                'etudiant.user',

                // Compatibilité V1
                'ambulance',
                'priseEnChargePar',

                // V2
                'demandeur',
                'victimeEtudiant',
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
         * Filtres V1 conservés pendant la transition.
         */
        if ($request->filled('statut')) {
            $query->where(
                'statut',
                $request->statut
            );
        }

        /*
         * Filtre V2 disponible.
         */
        if ($request->filled('statut_v2')) {
            $query->where(
                'statut_v2',
                $request->statut_v2
            );
        }

        if ($request->filled('niveau_urgence')) {
            $query->where(
                'niveau_urgence',
                $request->niveau_urgence
            );
        }

        if ($request->filled('date_debut')) {
            $query->whereDate(
                'date_heure',
                '>=',
                $request->date_debut
            );
        }

        if ($request->filled('date_fin')) {
            $query->whereDate(
                'date_heure',
                '<=',
                $request->date_fin
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VISIBILITÉ SELON LE RÔLE
        |--------------------------------------------------------------------------
        */

        if ($user->isEtudiant()) {
            if ($user->etudiant) {
                $query->where(
                    'etudiant_id',
                    $user->etudiant->id
                );
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isAmbulancier()) {
            /*
             * V2 :
             * l'ambulancier voit les alertes pour lesquelles
             * il possède au moins une intervention.
             */
            $query->whereHas(
                'interventions',
                function ($query) use ($user) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );
        }

        $alertes = $query
            ->orderByDesc('date_heure')
            ->paginate(15);

        /*
         * Statistiques générales des alertes.
         */
        $stats = [
            'total' =>
                Alerte::count(),

            'en_cours' =>
                Alerte::enCours()->count(),

            'terminees' =>
                Alerte::terminees()->count(),

            'annulees' =>
                Alerte::annulees()->count(),

            'aujourdhui' =>
                Alerte::whereDate(
                    'date_heure',
                    today()
                )->count(),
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

        /*
         * Conservé pour compatibilité avec la vue actuelle.
         *
         * Le choix manuel de l'ambulance n'est cependant plus utilisé
         * pour le dispatch automatique étudiant V2.
         */
        $ambulances = Ambulance::query()
            ->disponible()
            ->get();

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
                'ambulances',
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

                /*
                 * Conservé dans le formulaire existant.
                 *
                 * Le moteur V2 choisit néanmoins automatiquement
                 * l'ambulance pour un étudiant.
                 */
                'ambulance_id' =>
                    'nullable|exists:ambulances,id',

                'telephone_contact' =>
                    'nullable|string|max:20',

                'point_rdv' =>
                    'nullable|string|max:255',

                /*
                 * Admin
                 */
                'etudiant_id' =>
                    'nullable|exists:etudiants,id',

                'nom_patient' =>
                    'nullable|string|max:100',

                'prenom_patient' =>
                    'nullable|string|max:100',

                'email_contact' =>
                    'nullable|email|max:255',
            ]
        );

        if ($validator->fails()) {
            return $this->validationErrorResponse(
                $request,
                $validator->errors()
            );
        }

        $user = $request->user();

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
            | DÉTERMINER LA VICTIME
            |--------------------------------------------------------------------------
            */

            $etudiant = $this->resoudreEtudiantVictime(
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
            | LIMITATION DES ALERTES ACTIVES D'UN ÉTUDIANT
            |--------------------------------------------------------------------------
            */

            if ($user->isEtudiant()) {
                $alertesActives =
                    Alerte::query()
                        ->where(
                            'etudiant_id',
                            $etudiant->id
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
            | 1. CRÉATION + VALIDATION DE L'ALERTE
            |--------------------------------------------------------------------------
            */

            $alerte = DB::transaction(
                function () use (
                    $request,
                    $user,
                    $etudiant
                ) {
                    $alerte = Alerte::create([
                        /*
                         * Compatibilité V1
                         */
                        'etudiant_id' =>
                            $etudiant->id,

                        /*
                         * V2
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
                         * Localisation
                         */
                        'localisation' =>
                            $request->localisation,

                        'latitude' =>
                            $request->latitude,

                        'longitude' =>
                            $request->longitude,

                        'precision_gps' =>
                            $request->input(
                                'precision_gps'
                            ),

                        /*
                         * Médical
                         */
                        'description_etat' =>
                            $request->description_etat,

                        'premiers_soins' =>
                            $request->input(
                                'premiers_soins'
                            ),

                        /*
                         * V1
                         */
                        'niveau_urgence' =>
                            $request->input(
                                'niveau_urgence',
                                'normale'
                            ),

                        /*
                         * V2
                         */
                        'niveau_signale' =>
                            $request->input(
                                'niveau_urgence',
                                'normale'
                            ),

                        /*
                         * Workflow V1 + V2
                         */
                        'statut' =>
                            'envoyee',

                        'statut_v2' =>
                            'soumise',

                        /*
                         * Contact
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
                         * Date
                         */
                        'date_heure' =>
                            now(),

                        /*
                         * IMPORTANT :
                         * on ne remplit plus ambulance_id ici.
                         *
                         * L'affectation appartient maintenant
                         * à interventions.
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
            | 2. BROADCAST DE LA NOUVELLE ALERTE
            |--------------------------------------------------------------------------
            */

            try {
                broadcast(
                    new NouvelleAlerteEvent(
                        $alerte
                    )
                );
            } catch (Throwable $e) {
                Log::warning(
                    'Broadcast nouvelle alerte échoué',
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

            /*
            |--------------------------------------------------------------------------
            | 3. DISPATCH AUTOMATIQUE
            |--------------------------------------------------------------------------
            |
            | IMPORTANT :
            | on le fait après la création de l'alerte.
            |
            | Si aucune ambulance n'est disponible, l'alerte
            | ne doit pas être perdue.
            |
            */

            $intervention = null;

            try {
                $intervention =
                    $this
                        ->dispatchService
                        ->dispatcher(
                            $alerte
                        );

                $alerte->refresh();

                /*
                 * Diffuser le nouvel état si affectation réussie.
                 */
                if ($intervention) {
                    try {
                        broadcast(
                            new StatutAlerteChangeEvent(
                                $alerte
                            )
                        );
                    } catch (Throwable $e) {
                        Log::warning(
                            'Broadcast statut alerte échoué',
                            [
                                'alerte_id' =>
                                    $alerte->id,

                                'error' =>
                                    $e->getMessage(),
                            ]
                        );
                    }
                }
            } catch (Throwable $e) {
                /*
                 * Une erreur de dispatch ne doit pas supprimer
                 * l'alerte déjà créée.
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
            }

            /*
            |--------------------------------------------------------------------------
            | 4. RECHARGER LES DONNÉES
            |--------------------------------------------------------------------------
            */

            $alerte->refresh();

            $alerte->load([
                'etudiant.user',
                'demandeur',
                'victimeEtudiant',

                'interventions' => function ($query) {
                    $query->with([
                        'ambulance',
                        'ambulancier',
                    ]);
                },
            ]);

            /*
            |--------------------------------------------------------------------------
            | 5. RÉPONSE
            |--------------------------------------------------------------------------
            */

            $message =
                $intervention
                    ? '✅ Alerte envoyée et ambulance affectée avec succès !'
                    : '✅ Alerte envoyée avec succès. Recherche d’une ambulance en cours.';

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
                        'Une erreur est survenue : '
                        . $e->getMessage(),
                ], 500);
            }

            return back()
                ->withErrors([
                    'error' =>
                        'Une erreur est survenue : '
                        . $e->getMessage(),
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
        $alerte = Alerte::query()
            ->with([
                /*
                 * V1
                 */
                'etudiant.user',
                'ambulance.chauffeur',
                'priseEnChargePar',

                /*
                 * Historique V1
                 */
                'historique' => function ($query) {
                    $query
                        ->with('utilisateur')
                        ->latest();
                },

                /*
                 * V2
                 */
                'demandeur',
                'victimeEtudiant',

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                            'historique',
                        ])
                        ->latest('affectee_at');
                },
            ])
            ->findOrFail($id);

        $user = auth()->user();

        /*
         * Étudiant :
         * uniquement ses alertes.
         */
        if ($user->isEtudiant()) {
            if (
                !$user->etudiant
                || $alerte->etudiant_id
                    !== $user->etudiant->id
            ) {
                abort(
                    403,
                    'Vous n’avez pas accès à cette alerte.'
                );
            }
        }

        /*
         * Ambulancier :
         * uniquement si une intervention lui appartient.
         */
        if ($user->isAmbulancier()) {
            $autorise =
                $alerte
                    ->interventions()
                    ->where(
                        'ambulancier_user_id',
                        $user->id
                    )
                    ->exists();

            if (!$autorise) {
                abort(
                    403,
                    'Cette alerte ne vous est pas affectée.'
                );
            }
        }

        return view(
            'alertes.show',
            compact('alerte')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTES EN COURS
    |--------------------------------------------------------------------------
    |
    | Route conservée pour compatibilité.
    |
    | Le dashboard ambulancier V2 utilise désormais :
    |
    | GET /interventions
    |
    */

    public function enCours(Request $request)
    {
        $user = $request->user();

        $query = Alerte::query()
            ->with([
                'etudiant.user',
                'demandeur',
                'victimeEtudiant',

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                        ])
                        ->actives();
                },
            ])
            ->v2Actives()
            ->orderByDesc('date_heure');

        if ($user->isAmbulancier()) {
            $query->whereHas(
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

        $alertes = $query->get();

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
            compact('alertes')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HISTORIQUE
    |--------------------------------------------------------------------------
    */

    public function historique(Request $request)
    {
        $user = $request->user();

        $query = Alerte::query()
            ->with([
                'etudiant.user',
                'demandeur',
                'victimeEtudiant',

                'interventions' => function ($query) {
                    $query
                        ->with([
                            'ambulance',
                            'ambulancier',
                        ])
                        ->latest('affectee_at');
                },
            ]);

        if ($user->isEtudiant()) {
            if ($user->etudiant) {
                $query->where(
                    'etudiant_id',
                    $user->etudiant->id
                );
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isAmbulancier()) {
            $query->whereHas(
                'interventions',
                function ($query) use ($user) {
                    $query->where(
                        'ambulancier_user_id',
                        $user->id
                    );
                }
            );
        }

        if ($request->filled('statut')) {
            $query->where(
                'statut',
                $request->statut
            );
        }

        if ($request->filled('statut_v2')) {
            $query->where(
                'statut_v2',
                $request->statut_v2
            );
        }

        if ($request->filled('niveau_urgence')) {
            $query->where(
                'niveau_urgence',
                $request->niveau_urgence
            );
        }

        if ($request->filled('date_debut')) {
            $query->whereDate(
                'date_heure',
                '>=',
                $request->date_debut
            );
        }

        if ($request->filled('date_fin')) {
            $query->whereDate(
                'date_heure',
                '<=',
                $request->date_fin
            );
        }

        $alertes = $query
            ->orderByDesc('date_heure')
            ->paginate(20);

        return view(
            'alertes.historique',
            compact('alertes')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES ALERTES
    |--------------------------------------------------------------------------
    */

    public function statistiques(Request $request)
    {
        $query = Alerte::query();

        if (
            $request->filled('debut')
            && $request->filled('fin')
        ) {
            $query->whereBetween(
                'date_heure',
                [
                    $request->debut,
                    $request->fin,
                ]
            );
        }

        $stats = [
            'total' =>
                (clone $query)->count(),

            'par_statut' =>
                (clone $query)
                    ->select(
                        'statut',
                        DB::raw(
                            'count(*) as total'
                        )
                    )
                    ->groupBy('statut')
                    ->get(),

            'par_statut_v2' =>
                (clone $query)
                    ->select(
                        'statut_v2',
                        DB::raw(
                            'count(*) as total'
                        )
                    )
                    ->groupBy('statut_v2')
                    ->get(),

            'par_niveau_urgence' =>
                (clone $query)
                    ->select(
                        'niveau_urgence',
                        DB::raw(
                            'count(*) as total'
                        )
                    )
                    ->groupBy('niveau_urgence')
                    ->get(),

            'en_cours' =>
                (clone $query)
                    ->enCours()
                    ->count(),

            'terminees' =>
                (clone $query)
                    ->terminees()
                    ->count(),

            'temps_moyen_reponse' =>
                $this
                    ->calculerTempsMoyenReponse(
                        clone $query
                    ),

            'temps_moyen_intervention' =>
                $this
                    ->calculerTempsMoyenIntervention(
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
    | ROUTES LEGACY V1
    |--------------------------------------------------------------------------
    |
    | Ces méthodes restent temporairement présentes afin de ne pas casser
    | les anciennes vues.
    |
    | MAIS elles n'appellent plus Alerte::accepterAlerte(),
    | departAmbulance(), arriverSurPlace(), terminerAlerte(), etc.
    |
    | Elles délèguent maintenant le workflow à InterventionService.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | LEGACY : ACCEPT
    |--------------------------------------------------------------------------
    */

    public function accept(
        Request $request,
        $id
    ) {
        $user = $request->user();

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
    | LEGACY : START
    |--------------------------------------------------------------------------
    */

    public function start($id)
    {
        $request = request();
        $user = $request->user();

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
    | LEGACY : ARRIVE
    |--------------------------------------------------------------------------
    */

    public function arrive($id)
    {
        $request = request();
        $user = $request->user();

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
    | LEGACY : UPDATE STATUT
    |--------------------------------------------------------------------------
    */

    public function updateStatut(
        Request $request,
        $id
    ) {
        $user = $request->user();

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
             * Annulation :
             * peut également être demandée par l'admin.
             */
            if ($statut === 'annulee') {
                return $this->annulerDepuisAlerte(
                    $request,
                    $alerte
                );
            }

            /*
             * Les autres transitions opérationnelles sont
             * réalisées par l'ambulancier affecté.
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

            $intervention = match ($statut) {
                /*
                 * Correspondance V1 -> V2
                 */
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
                    $intervention,
            ]);

        } catch (Throwable $e) {
            Log::error(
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
    | LEGACY : COMPLETE
    |--------------------------------------------------------------------------
    */

    public function complete($id)
    {
        $request = request();
        $user = $request->user();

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
    | MÉTHODES PRIVÉES
    |--------------------------------------------------------------------------
    */

    /**
     * Résout l'étudiant correspondant à la victime.
     */
    private function resoudreEtudiantVictime(
        Request $request,
        User $user
    ): ?Etudiant {
        /*
         * Étudiant connecté :
         * toujours son propre profil.
         */
        if ($user->isEtudiant()) {
            /*
             * Avec la contrainte V2 UNIQUE(etudiants.user_id),
             * il ne doit exister qu'un seul profil.
             */
            if (!$user->etudiant) {
                $nameParts =
                    preg_split(
                        '/\s+/',
                        trim($user->name),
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
                            strtoupper($nom),

                        'prenom' =>
                            ucfirst($prenom),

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
         * Admin :
         * en V2, sélectionner un étudiant existant.
         */
        if (
            $user->isAdmin()
            && $request->filled('etudiant_id')
        ) {
            return Etudiant::find(
                $request->etudiant_id
            );
        }

        /*
         * IMPORTANT :
         *
         * L'ancienne logique créait un "Etudiant temporaire"
         * avec user_id = ID de l'admin.
         *
         * Ce n'est plus valide en V2 car etudiants.user_id
         * possède désormais une contrainte UNIQUE.
         *
         * Pour gérer une victime extérieure/non étudiante,
         * nous ferons plus tard une migration dédiée permettant
         * etudiant_id nullable ou une vraie entité victime.
         */
        return null;
    }

    /**
     * Détermine le type de victime.
     */
    private function determinerTypeVictime(
        User $demandeur,
        Etudiant $victime
    ): string {
        if (
            $demandeur->isEtudiant()
            && $demandeur->id
                === $victime->user_id
        ) {
            return 'soi_meme';
        }

        return 'autre_etudiant';
    }

    /**
     * Génère une référence unique pour une alerte.
     */
    private function genererReferenceAlerte(): string
    {
        do {
            $reference =
                'ALT-'
                . now()->format('Ymd')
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
            Alerte::where(
                'reference',
                $reference
            )->exists()
        );

        return $reference;
    }

    /**
     * Cherche l'intervention active d'une alerte.
     *
     * Si un ambulancier est fourni, elle doit lui appartenir.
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

    /**
     * Annulation compatible V2.
     */
    private function annulerDepuisAlerte(
        Request $request,
        Alerte $alerte
    ) {
        $user =
            $request->user();

        /*
         * Autorisation.
         */
        if ($user->isEtudiant()) {
            if (
                !$user->etudiant
                || $alerte->etudiant_id
                    !== $user->etudiant->id
            ) {
                return $this->errorResponse(
                    $request,
                    'Vous ne pouvez pas annuler cette alerte.',
                    403
                );
            }
        } elseif ($user->isAmbulancier()) {
            $autorise =
                $alerte
                    ->interventions()
                    ->where(
                        'ambulancier_user_id',
                        $user->id
                    )
                    ->exists();

            if (!$autorise) {
                return $this->errorResponse(
                    $request,
                    'Cette alerte ne vous est pas affectée.',
                    403
                );
            }
        } elseif (!$user->isAdmin()) {
            return $this->errorResponse(
                $request,
                'Accès non autorisé.',
                403
            );
        }

        $motif =
            trim(
                (string) $request->input(
                    'commentaire',
                    $request->input(
                        'motif',
                        'Annulation demandée par l’utilisateur.'
                    )
                )
            );

        try {
            $intervention =
                $this
                    ->trouverInterventionActive(
                        $alerte
                    );

            /*
             * Si une intervention existe,
             * InterventionService orchestre toute la libération.
             */
            if ($intervention) {
                $intervention =
                    $this
                        ->interventionService
                        ->annuler(
                            $intervention,
                            $user,
                            $motif
                        );

                $alerte->refresh();
            } else {
                /*
                 * Pas encore d'intervention :
                 * workflow de l'alerte directement.
                 */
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
                        );
            }

            if ($request->expectsJson()) {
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
                ->route('alertes.index')
                ->with(
                    'success',
                    '🗑️ Alerte #'
                    . $alerte->id
                    . ' annulée.'
                );

        } catch (Throwable $e) {
            Log::error(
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

    /**
     * Temps moyen avant première prise en charge V1.
     *
     * Conservé pour les statistiques historiques.
     */
    private function calculerTempsMoyenReponse(
        $query
    ) {
        $alertes =
            $query
                ->whereNotNull(
                    'prise_en_charge_at'
                )
                ->get();

        if ($alertes->isEmpty()) {
            return null;
        }

        $totalMinutes =
            $alertes->sum(
                function ($alerte) {
                    return $alerte
                        ->date_heure
                        ->diffInMinutes(
                            $alerte
                                ->prise_en_charge_at
                        );
                }
            );

        return round(
            $totalMinutes
            / $alertes->count(),
            2
        );
    }

    /**
     * Durée moyenne historique des alertes V1.
     */
    private function calculerTempsMoyenIntervention(
        $query
    ) {
        $alertes =
            $query
                ->whereNotNull(
                    'terminee_at'
                )
                ->get();

        if ($alertes->isEmpty()) {
            return null;
        }

        $totalMinutes =
            $alertes->sum(
                function ($alerte) {
                    return $alerte
                        ->date_heure
                        ->diffInMinutes(
                            $alerte
                                ->terminee_at
                        );
                }
            );

        return round(
            $totalMinutes
            / $alertes->count(),
            2
        );
    }

    /**
     * Réponse commune pour les anciennes routes.
     */
    private function legacySuccessResponse(
        Request $request,
        Alerte $alerte,
        Intervention $intervention,
        string $message
    ) {
        $alerte->refresh();

        if ($request->expectsJson()) {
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

    /**
     * Gestion des erreurs des routes legacy.
     */
    private function legacyExceptionResponse(
        Request $request,
        Alerte $alerte,
        Throwable $e
    ) {
        Log::error(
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

    /**
     * Réponse d'erreur commune.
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

    /**
     * Réponse validation.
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
            ->withErrors($errors)
            ->withInput();
    }
}