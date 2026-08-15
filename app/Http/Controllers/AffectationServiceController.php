<?php

namespace App\Http\Controllers;

use App\Models\AffectationService;
use App\Models\Ambulance;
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
        | FILTRES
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

        if ($request->filled('ambulancier_id')) {
            $query->where(
                'ambulancier_user_id',
                (int) $request->input('ambulancier_id')
            );
        }

        if ($request->filled('ambulance_id')) {
            $query->where(
                'ambulance_id',
                (int) $request->input('ambulance_id')
            );
        }

        if ($request->filled('statut')) {
            $statut = $request->input('statut');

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
             * Affectation dont la fenêtre horaire
             * est terminée mais qui n'a pas encore
             * été clôturée administrativement.
             */
            if ($statut === 'expire') {
                $query
                    ->where(
                        'statut',
                        AffectationService::STATUT_ACTIF
                    )
                    ->whereNotNull('fin_service')
                    ->where(
                        'fin_service',
                        '<',
                        now()
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TRI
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
            ->orderByDesc('debut_service')
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | FILTRES UI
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
            ->orderBy('immatriculation')
            ->get([
                'id',
                'immatriculation',
                'marque',
                'modele',
                'statut_technique',
                'statut_disponibilite',
            ]);

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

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
         * Pour une planification future, une ambulance
         * peut actuellement être occupée.
         *
         * Elle doit néanmoins être techniquement
         * opérationnelle au moment de la planification.
         */
        $ambulances = Ambulance::query()
            ->where(
                'statut_technique',
                'operationnelle'
            )
            ->orderBy('immatriculation')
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
         * Petite tolérance afin qu'un formulaire
         * ouvert depuis quelques minutes ne soit
         * pas rejeté inutilement.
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
            $affectation = DB::transaction(
                function () use (
                    $validated,
                    $debut,
                    $fin
                ) {
                    /*
                     * Les verrous sur les ressources évitent
                     * deux créations simultanées concurrentes.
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
                     * Validation métier de l'ambulancier.
                     */
                    if (!$ambulancier->isAmbulancier()) {
                        throw ValidationException::withMessages([
                            'ambulancier_user_id' =>
                                'L’utilisateur sélectionné n’est pas un ambulancier.',
                        ]);
                    }

                    if (!$ambulancier->is_active) {
                        throw ValidationException::withMessages([
                            'ambulancier_user_id' =>
                                'Cet ambulancier est actuellement désactivé.',
                        ]);
                    }

                    /*
                     * Une ambulance hors service / maintenance
                     * ne doit pas être planifiée.
                     */
                    if (
                        $ambulance->statut_technique
                        !== 'operationnelle'
                    ) {
                        throw ValidationException::withMessages([
                            'ambulance_id' =>
                                'Cette ambulance n’est pas techniquement opérationnelle.',
                        ]);
                    }

                    /*
                     * Vérification des chevauchements.
                     */
                    $this->verifierChevauchements(
                        ambulanceId: $ambulance->id,
                        ambulancierId: $ambulancier->id,
                        debut: $debut,
                        fin: $fin
                    );

                    return AffectationService::create([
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
        $this->verifierAdministrateur($request);

        try {
            DB::transaction(
                function () use ($affectation) {
                    $service = AffectationService::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $affectation->id
                        );

                    if (!$service->estPlanifiee()) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Seule une garde planifiée peut être démarrée.',
                        ]);
                    }

                    /*
                     * Une garde déjà arrivée après sa fin
                     * ne peut plus être démarrée.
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
                     * Pas de démarrage anticipé arbitraire.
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

                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $service->ambulance_id
                        );

                    $ambulancier = User::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $service->ambulancier_user_id
                        );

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

                    if (
                        $ambulance->statut_technique
                        !== 'operationnelle'
                    ) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'L’ambulance n’est pas techniquement opérationnelle.',
                        ]);
                    }

                    /*
                     * Pas deux gardes actives pour le même ambulancier.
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

                    if ($autreServiceAmbulancier) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Cet ambulancier possède déjà une garde active.',
                        ]);
                    }

                    /*
                     * Pas deux équipes sur la même ambulance.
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

                    if ($autreServiceAmbulance) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Cette ambulance possède déjà une garde active.',
                        ]);
                    }

                    /*
                     * Incohérences opérationnelles.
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
                     * La date devient le démarrage réel.
                     */
                    $service->update([
                        'debut_service' =>
                            now(),

                        'statut' =>
                            AffectationService::STATUT_ACTIF,
                    ]);

                    /*
                     * Une ambulance opérationnelle couverte
                     * par une garde active devient disponible
                     * pour le dispatch.
                     *
                     * chauffeur_id V1 n'est PAS modifié.
                     */
                    $ambulance->update([
                        'statut_disponibilite' =>
                            'disponible',
                    ]);
                },
                3
            );

            return back()->with(
                'success',
                'La garde est maintenant active. L’ambulance peut être mobilisée.'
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
                        $request->user()?->id,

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
                function () use ($affectation) {
                    $service = AffectationService::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $affectation->id
                        );

                    if (
                        $service->statut
                        !== AffectationService::STATUT_ACTIF
                    ) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Seule une garde active peut être terminée.',
                        ]);
                    }

                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $service->ambulance_id
                        );

                    $ambulancier = User::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $service->ambulancier_user_id
                        );

                    /*
                     * On ne libère jamais une équipe
                     * pendant une urgence active.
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

                    $service->update([
                        'fin_service' =>
                            now(),

                        'statut' =>
                            AffectationService::STATUT_TERMINE,
                    ]);

                    /*
                     * Sans garde active, l'ambulance ne doit
                     * plus être proposée comme disponible.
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

                    if (!$autreServiceActif) {
                        $ambulance->update([
                            'statut_disponibilite' =>
                                'indisponible',
                        ]);
                    }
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
                function () use ($affectation) {
                    $service = AffectationService::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $affectation->id
                        );

                    if (!$service->estPlanifiee()) {
                        throw ValidationException::withMessages([
                            'service' =>
                                'Seule une garde planifiée peut être annulée.',
                        ]);
                    }

                    $service->update([
                        'statut' =>
                            AffectationService::STATUT_ANNULE,
                    ]);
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

        $servicesExpirees =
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
         * Même définition opérationnelle que le dispatch :
         *
         * - technique opérationnelle
         * - disponibilité disponible
         * - GPS
         * - garde active
         * - aucune intervention active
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
                $servicesExpirees,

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
        $periode = AffectationService::query()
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

        if ($conflitAmbulance) {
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

        if ($conflitAmbulancier) {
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