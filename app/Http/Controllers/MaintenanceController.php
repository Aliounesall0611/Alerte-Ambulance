<?php

namespace App\Http\Controllers;

use App\Models\AffectationService;
use App\Models\Ambulance;
use App\Models\AuditLog;
use App\Models\Maintenance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class MaintenanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->verifierAdministrateur($request);

        $query = Maintenance::query()
            ->with([
                'ambulance',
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
                        ->where(
                            'type_maintenance',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'description',
                            'ILIKE',
                            '%' . $search . '%'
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
        | AMBULANCE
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
        | STATUT
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut')) {
            $statut = (string) $request->input(
                'statut'
            );

            if (
                in_array(
                    $statut,
                    Maintenance::STATUTS,
                    true
                )
            ) {
                $query->where(
                    'statut',
                    $statut
                );
            }

            if ($statut === 'en_retard') {
                $query
                    ->where(
                        'statut',
                        'planifiee'
                    )
                    ->where(
                        'date_debut',
                        '<',
                        now()
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $maintenances = $query
            ->orderByRaw(
                "
                CASE
                    WHEN statut = 'en_cours' THEN 0
                    WHEN statut = 'planifiee' THEN 1
                    WHEN statut = 'terminee' THEN 2
                    WHEN statut = 'annulee' THEN 3
                    ELSE 4
                END
                "
            )
            ->orderByDesc('date_debut')
            ->paginate(20)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | AMBULANCES POUR FILTRE
        |--------------------------------------------------------------------------
        */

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


        $stats = $this->statistiques();


        return view(
            'maintenances.index',
            compact(
                'maintenances',
                'ambulances',
                'stats'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $this->verifierAdministrateur($request);

        $ambulances = Ambulance::query()
            ->orderBy('immatriculation')
            ->get([
                'id',
                'immatriculation',
                'marque',
                'modele',
                'kilometrage',
                'statut_technique',
                'statut_disponibilite',
            ]);

        return view(
            'maintenances.create',
            compact(
                'ambulances'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PLANIFIER UNE MAINTENANCE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->verifierAdministrateur($request);

        $validated = $request->validate([
            'ambulance_id' => [
                'required',
                'integer',
                'exists:ambulances,id',
            ],

            'type_maintenance' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'kilometrage' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'date_debut' => [
                'required',
                'date',
            ],

            'date_fin' => [
                'nullable',
                'date',
                'after:date_debut',
            ],

            'prochaine_echeance' => [
                'nullable',
                'date',
                'after_or_equal:date_debut',
            ],

            'cout' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],
        ]);


        $debut = Carbon::parse(
            $validated['date_debut']
        );

        $fin = !empty(
            $validated['date_fin']
        )
            ? Carbon::parse(
                $validated['date_fin']
            )
            : null;


        try {
            DB::transaction(
                function () use (
                    $validated,
                    $debut,
                    $fin
                ) {
                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $validated['ambulance_id']
                        );


                    /*
                     * Une maintenance planifiée/en cours
                     * ne doit pas chevaucher une autre
                     * maintenance de la même ambulance.
                     */
                    $finComparaison = $fin
                        ?? $debut
                            ->copy()
                            ->addYears(10);


                    $conflit = Maintenance::query()
                        ->where(
                            'ambulance_id',
                            $ambulance->id
                        )
                        ->whereIn(
                            'statut',
                            [
                                'planifiee',
                                'en_cours',
                            ]
                        )
                        ->where(
                            'date_debut',
                            '<',
                            $finComparaison
                        )
                        ->where(
                            function (Builder $query) use ($debut) {
                                $query
                                    ->whereNull(
                                        'date_fin'
                                    )
                                    ->orWhere(
                                        'date_fin',
                                        '>',
                                        $debut
                                    );
                            }
                        )
                        ->exists();


                    if ($conflit) {
                        throw ValidationException::withMessages([
                            'date_debut' =>
                                'Cette ambulance possède déjà une maintenance planifiée ou en cours sur cette période.',
                        ]);
                    }


                    /*
                     * Création.
                     */
                    $maintenance = Maintenance::create([
                        'ambulance_id' =>
                            $ambulance->id,

                        'type_maintenance' =>
                            trim(
                                $validated['type_maintenance']
                            ),

                        'description' =>
                            !empty(
                                $validated['description']
                            )
                                ? trim(
                                    $validated['description']
                                )
                                : null,

                        'kilometrage' =>
                            $validated['kilometrage']
                            ?? $ambulance->kilometrage,

                        'date_debut' =>
                            $debut,

                        'date_fin' =>
                            $fin,

                        'prochaine_echeance' =>
                            $validated['prochaine_echeance']
                            ?? null,

                        'cout' =>
                            $validated['cout']
                            ?? null,

                        'statut' =>
                            'planifiee',
                    ]);


                    /*
                     * Audit.
                     */
                    AuditLog::enregistrer(
                        action:
                            'maintenance_planifiee',

                        entityType:
                            'maintenance',

                        entityId:
                            $maintenance->id,

                        oldValues:
                            null,

                        newValues: [
                            'ambulance_id' =>
                                $maintenance->ambulance_id,

                            'type_maintenance' =>
                                $maintenance->type_maintenance,

                            'kilometrage' =>
                                $maintenance->kilometrage,

                            'date_debut' =>
                                $maintenance
                                    ->date_debut
                                    ?->toIso8601String(),

                            'date_fin' =>
                                $maintenance
                                    ->date_fin
                                    ?->toIso8601String(),

                            'prochaine_echeance' =>
                                $maintenance
                                    ->prochaine_echeance
                                    ?->format('Y-m-d'),

                            'cout' =>
                                $maintenance->cout,

                            'statut' =>
                                $maintenance->statut,
                        ]
                    );
                },
                3
            );


            return redirect()
                ->route(
                    'maintenances.index'
                )
                ->with(
                    'success',
                    'La maintenance a été planifiée avec succès.'
                );

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            Log::error(
                'Erreur planification maintenance',
                [
                    'user_id' =>
                        $request->user()?->id,

                    'ambulance_id' =>
                        $validated['ambulance_id']
                        ?? null,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()
                ->withInput()
                ->withErrors([
                    'maintenance' =>
                        'Impossible de planifier cette maintenance pour le moment.',
                ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | DÉMARRER
    |--------------------------------------------------------------------------
    */

    public function demarrer(
        Request $request,
        Maintenance $maintenance
    ) {
        $this->verifierAdministrateur($request);

        try {
            DB::transaction(
                function () use (
                    $maintenance
                ) {
                    $maintenance = Maintenance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $maintenance->id
                        );


                    if (
                        $maintenance->statut
                        !== 'planifiee'
                    ) {
                        throw ValidationException::withMessages([
                            'maintenance' =>
                                'Seule une maintenance planifiée peut être démarrée.',
                        ]);
                    }


                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $maintenance->ambulance_id
                        );


                    /*
                     * Une ambulance engagée dans une urgence
                     * ne peut pas entrer en maintenance.
                     */
                    if (
                        $ambulance
                            ->aUneInterventionActive()
                    ) {
                        throw ValidationException::withMessages([
                            'maintenance' =>
                                'Impossible de démarrer la maintenance : cette ambulance possède une intervention active.',
                        ]);
                    }


                    /*
                     * Protection contre une seconde
                     * maintenance active.
                     */
                    $autreMaintenance =
                        Maintenance::query()
                            ->where(
                                'ambulance_id',
                                $ambulance->id
                            )
                            ->where(
                                'statut',
                                'en_cours'
                            )
                            ->where(
                                'id',
                                '<>',
                                $maintenance->id
                            )
                            ->exists();


                    if ($autreMaintenance) {
                        throw ValidationException::withMessages([
                            'maintenance' =>
                                'Cette ambulance possède déjà une maintenance en cours.',
                        ]);
                    }


                    /*
                     * États avant modification.
                     */
                    $ancienEtatMaintenance = [
                        'statut' =>
                            $maintenance->statut,

                        'date_debut' =>
                            $maintenance
                                ->date_debut
                                ?->toIso8601String(),

                        'date_fin' =>
                            $maintenance
                                ->date_fin
                                ?->toIso8601String(),
                    ];


                    $ancienEtatAmbulance = [
                        'statut_technique' =>
                            $ambulance->statut_technique,

                        'statut_disponibilite' =>
                            $ambulance->statut_disponibilite,
                    ];


                    /*
                     * Maintenance active.
                     */
                    $maintenance->update([
                        'date_debut' =>
                            now(),

                        'statut' =>
                            'en_cours',
                    ]);


                    /*
                     * L'ambulance devient indisponible.
                     */
                    $ambulance->update([
                        'statut_technique' =>
                            'maintenance',

                        'statut_disponibilite' =>
                            'indisponible',
                    ]);


                    /*
                     * Audit.
                     */
                    AuditLog::enregistrer(
                        action:
                            'maintenance_demarrage',

                        entityType:
                            'maintenance',

                        entityId:
                            $maintenance->id,

                        oldValues: [
                            'maintenance' =>
                                $ancienEtatMaintenance,

                            'ambulance' =>
                                $ancienEtatAmbulance,
                        ],

                        newValues: [
                            'maintenance' => [
                                'statut' =>
                                    $maintenance->statut,

                                'date_debut' =>
                                    $maintenance
                                        ->date_debut
                                        ?->toIso8601String(),

                                'date_fin' =>
                                    $maintenance
                                        ->date_fin
                                        ?->toIso8601String(),
                            ],

                            'ambulance' => [
                                'id' =>
                                    $ambulance->id,

                                'statut_technique' =>
                                    $ambulance
                                        ->statut_technique,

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
                'La maintenance a été démarrée. L’ambulance est maintenant indisponible.'
            );

        } catch (ValidationException $e) {
            return back()
                ->withErrors(
                    $e->errors()
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur démarrage maintenance',
                [
                    'maintenance_id' =>
                        $maintenance->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()->withErrors([
                'maintenance' =>
                    'Impossible de démarrer cette maintenance pour le moment.',
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | TERMINER
    |--------------------------------------------------------------------------
    */

    public function terminer(
        Request $request,
        Maintenance $maintenance
    ) {
        $this->verifierAdministrateur($request);


        $validated = $request->validate([
            'cout' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'kilometrage' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'prochaine_echeance' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
        ]);


        try {
            DB::transaction(
                function () use (
                    $maintenance,
                    $validated
                ) {
                    $maintenance = Maintenance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $maintenance->id
                        );


                    if (
                        $maintenance->statut
                        !== 'en_cours'
                    ) {
                        throw ValidationException::withMessages([
                            'maintenance' =>
                                'Seule une maintenance en cours peut être terminée.',
                        ]);
                    }


                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $maintenance->ambulance_id
                        );


                    /*
                     * État avant modification.
                     */
                    $ancienEtatMaintenance = [
                        'statut' =>
                            $maintenance->statut,

                        'date_debut' =>
                            $maintenance
                                ->date_debut
                                ?->toIso8601String(),

                        'date_fin' =>
                            $maintenance
                                ->date_fin
                                ?->toIso8601String(),

                        'kilometrage' =>
                            $maintenance->kilometrage,

                        'cout' =>
                            $maintenance->cout,

                        'prochaine_echeance' =>
                            $maintenance
                                ->prochaine_echeance
                                ?->format('Y-m-d'),
                    ];


                    $ancienEtatAmbulance = [
                        'statut_technique' =>
                            $ambulance->statut_technique,

                        'statut_disponibilite' =>
                            $ambulance->statut_disponibilite,

                        'kilometrage' =>
                            $ambulance->kilometrage,

                        'derniere_maintenance' =>
                            $ambulance
                                ->derniere_maintenance
                                ?->format('Y-m-d'),

                        'prochaine_maintenance' =>
                            $ambulance
                                ->prochaine_maintenance
                                ?->format('Y-m-d'),
                    ];


                    $kilometrage =
                        $validated['kilometrage']
                        ?? $maintenance->kilometrage
                        ?? $ambulance->kilometrage;


                    $prochaineEcheance =
                        $validated['prochaine_echeance']
                        ?? $maintenance
                            ->prochaine_echeance;


                    /*
                     * Terminer la maintenance.
                     */
                    $maintenance->update([
                        'date_fin' =>
                            now(),

                        'kilometrage' =>
                            $kilometrage,

                        'cout' =>
                            $validated['cout']
                            ?? $maintenance->cout,

                        'prochaine_echeance' =>
                            $prochaineEcheance,

                        'statut' =>
                            'terminee',
                    ]);


                    /*
                     * Recalcul de la disponibilité.
                     */
                    $disponibilite =
                        'indisponible';


                    if (
                        $ambulance
                            ->aUneInterventionActive()
                    ) {
                        $disponibilite =
                            'en_intervention';

                    } else {
                        $serviceActif =
                            AffectationService::query()
                                ->actives()
                                ->where(
                                    'ambulance_id',
                                    $ambulance->id
                                )
                                ->exists();

                        if ($serviceActif) {
                            $disponibilite =
                                'disponible';
                        }
                    }


                    /*
                     * Remettre techniquement l'ambulance
                     * en état opérationnel.
                     */
                    $ambulance->update([
                        'statut_technique' =>
                            'operationnelle',

                        'statut_disponibilite' =>
                            $disponibilite,

                        'kilometrage' =>
                            $kilometrage,

                        'derniere_maintenance' =>
                            now()->toDateString(),

                        'prochaine_maintenance' =>
                            $prochaineEcheance,
                    ]);


                    /*
                     * Audit.
                     */
                    AuditLog::enregistrer(
                        action:
                            'maintenance_terminee',

                        entityType:
                            'maintenance',

                        entityId:
                            $maintenance->id,

                        oldValues: [
                            'maintenance' =>
                                $ancienEtatMaintenance,

                            'ambulance' =>
                                $ancienEtatAmbulance,
                        ],

                        newValues: [
                            'maintenance' => [
                                'statut' =>
                                    $maintenance->statut,

                                'date_fin' =>
                                    $maintenance
                                        ->date_fin
                                        ?->toIso8601String(),

                                'kilometrage' =>
                                    $maintenance->kilometrage,

                                'cout' =>
                                    $maintenance->cout,

                                'prochaine_echeance' =>
                                    $maintenance
                                        ->prochaine_echeance
                                        ?->format('Y-m-d'),
                            ],

                            'ambulance' => [
                                'id' =>
                                    $ambulance->id,

                                'statut_technique' =>
                                    $ambulance
                                        ->statut_technique,

                                'statut_disponibilite' =>
                                    $ambulance
                                        ->statut_disponibilite,

                                'kilometrage' =>
                                    $ambulance->kilometrage,

                                'derniere_maintenance' =>
                                    $ambulance
                                        ->derniere_maintenance
                                        ?->format('Y-m-d'),

                                'prochaine_maintenance' =>
                                    $ambulance
                                        ->prochaine_maintenance
                                        ?->format('Y-m-d'),
                            ],
                        ]
                    );
                },
                3
            );


            return back()->with(
                'success',
                'La maintenance a été terminée avec succès.'
            );

        } catch (ValidationException $e) {
            return back()
                ->withErrors(
                    $e->errors()
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur fin maintenance',
                [
                    'maintenance_id' =>
                        $maintenance->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()->withErrors([
                'maintenance' =>
                    'Impossible de terminer cette maintenance pour le moment.',
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ANNULER
    |--------------------------------------------------------------------------
    */

    public function annuler(
        Request $request,
        Maintenance $maintenance
    ) {
        $this->verifierAdministrateur($request);


        try {
            DB::transaction(
                function () use (
                    $maintenance
                ) {
                    $maintenance = Maintenance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $maintenance->id
                        );


                    if (
                        $maintenance->statut
                        !== 'planifiee'
                    ) {
                        throw ValidationException::withMessages([
                            'maintenance' =>
                                'Seule une maintenance planifiée peut être annulée.',
                        ]);
                    }


                    $ancienEtat = [
                        'statut' =>
                            $maintenance->statut,

                        'date_debut' =>
                            $maintenance
                                ->date_debut
                                ?->toIso8601String(),

                        'date_fin' =>
                            $maintenance
                                ->date_fin
                                ?->toIso8601String(),
                    ];


                    $maintenance->update([
                        'statut' =>
                            'annulee',
                    ]);


                    AuditLog::enregistrer(
                        action:
                            'maintenance_annulee',

                        entityType:
                            'maintenance',

                        entityId:
                            $maintenance->id,

                        oldValues:
                            $ancienEtat,

                        newValues: [
                            'statut' =>
                                $maintenance->statut,

                            'date_debut' =>
                                $maintenance
                                    ->date_debut
                                    ?->toIso8601String(),

                            'date_fin' =>
                                $maintenance
                                    ->date_fin
                                    ?->toIso8601String(),

                            'ambulance_id' =>
                                $maintenance->ambulance_id,
                        ]
                    );
                },
                3
            );


            return back()->with(
                'success',
                'La maintenance planifiée a été annulée.'
            );

        } catch (ValidationException $e) {
            return back()
                ->withErrors(
                    $e->errors()
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur annulation maintenance',
                [
                    'maintenance_id' =>
                        $maintenance->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()->withErrors([
                'maintenance' =>
                    'Impossible d’annuler cette maintenance.',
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
        return [
            'en_cours' =>
                Maintenance::query()
                    ->where(
                        'statut',
                        'en_cours'
                    )
                    ->count(),

            'planifiees' =>
                Maintenance::query()
                    ->where(
                        'statut',
                        'planifiee'
                    )
                    ->count(),

            'en_retard' =>
                Maintenance::query()
                    ->where(
                        'statut',
                        'planifiee'
                    )
                    ->where(
                        'date_debut',
                        '<',
                        now()
                    )
                    ->count(),

            'terminees_mois' =>
                Maintenance::query()
                    ->where(
                        'statut',
                        'terminee'
                    )
                    ->whereBetween(
                        'date_fin',
                        [
                            now()
                                ->copy()
                                ->startOfMonth(),

                            now()
                                ->copy()
                                ->endOfMonth(),
                        ]
                    )
                    ->count(),

            'ambulances_maintenance' =>
                Ambulance::query()
                    ->where(
                        'statut_technique',
                        'maintenance'
                    )
                    ->count(),

            'cout_mois' =>
                Maintenance::query()
                    ->where(
                        'statut',
                        'terminee'
                    )
                    ->whereBetween(
                        'date_fin',
                        [
                            now()
                                ->copy()
                                ->startOfMonth(),

                            now()
                                ->copy()
                                ->endOfMonth(),
                        ]
                    )
                    ->sum('cout'),
        ];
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