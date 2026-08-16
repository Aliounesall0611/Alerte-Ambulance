<?php

namespace App\Http\Controllers;

use App\Models\Ambulance;
use App\Models\AuditLog;
use App\Models\Equipement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class EquipementController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CATALOGUE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->verifierAdministrateur($request);

        $query = Equipement::query();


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
                            'code',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'nom',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'categorie',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'description',
                            'ILIKE',
                            '%' . $search . '%'
                        );
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CATÉGORIE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('categorie')) {
            $query->where(
                'categorie',
                $request->input(
                    'categorie'
                )
            );
        }


        /*
        |--------------------------------------------------------------------------
        | STATUT
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut')) {
            if (
                $request->input('statut')
                === 'actif'
            ) {
                $query->where(
                    'is_active',
                    true
                );
            }


            if (
                $request->input('statut')
                === 'inactif'
            ) {
                $query->where(
                    'is_active',
                    false
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $equipements = $query
            ->orderByDesc('is_active')
            ->orderBy('categorie')
            ->orderBy('nom')
            ->paginate(20)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | CATÉGORIES
        |--------------------------------------------------------------------------
        */

        $categories = Equipement::query()
            ->whereNotNull('categorie')
            ->where(
                'categorie',
                '<>',
                ''
            )
            ->distinct()
            ->orderBy('categorie')
            ->pluck('categorie');


        /*
        |--------------------------------------------------------------------------
        | AMBULANCES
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
            ]);


        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $stats = [
            'total' =>
                Equipement::query()
                    ->count(),

            'actifs' =>
                Equipement::query()
                    ->where(
                        'is_active',
                        true
                    )
                    ->count(),

            'inactifs' =>
                Equipement::query()
                    ->where(
                        'is_active',
                        false
                    )
                    ->count(),

            'categories' =>
                Equipement::query()
                    ->whereNotNull(
                        'categorie'
                    )
                    ->where(
                        'categorie',
                        '<>',
                        ''
                    )
                    ->distinct()
                    ->count(
                        'categorie'
                    ),

            'unites_installees' =>
                (int) DB::table(
                    'ambulance_equipement'
                )->sum(
                    'quantite'
                ),

            'ambulances_equipees' =>
                DB::table(
                    'ambulance_equipement'
                )
                    ->distinct()
                    ->count(
                        'ambulance_id'
                    ),
        ];


        return view(
            'equipements.index',
            compact(
                'equipements',
                'categories',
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

        return view(
            'equipements.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->verifierAdministrateur($request);


        $request->merge([
            'code' =>
                strtoupper(
                    trim(
                        (string) $request
                            ->input('code')
                    )
                ),
        ]);


        $validated = $request->validate(
            [
                'code' => [
                    'required',
                    'string',
                    'max:50',
                    'unique:equipements,code',
                ],

                'nom' => [
                    'required',
                    'string',
                    'max:150',
                ],

                'categorie' => [
                    'nullable',
                    'string',
                    'max:100',
                ],

                'description' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],
            ],
            [
                'code.required' =>
                    'Le code de l’équipement est obligatoire.',

                'code.unique' =>
                    'Ce code d’équipement est déjà utilisé.',

                'nom.required' =>
                    'Le nom de l’équipement est obligatoire.',
            ]
        );


        try {
            DB::transaction(
                function () use (
                    $validated
                ) {
                    $equipement =
                        Equipement::create([
                            'code' =>
                                $validated['code'],

                            'nom' =>
                                trim(
                                    $validated['nom']
                                ),

                            'categorie' =>
                                !empty(
                                    $validated['categorie']
                                )
                                    ? trim(
                                        $validated['categorie']
                                    )
                                    : null,

                            'description' =>
                                !empty(
                                    $validated['description']
                                )
                                    ? trim(
                                        $validated['description']
                                    )
                                    : null,

                            'is_active' =>
                                true,
                        ]);


                    AuditLog::enregistrer(
                        action:
                            'equipement_creation',

                        entityType:
                            'equipement',

                        entityId:
                            $equipement->id,

                        oldValues:
                            null,

                        newValues: [
                            'code' =>
                                $equipement->code,

                            'nom' =>
                                $equipement->nom,

                            'categorie' =>
                                $equipement->categorie,

                            'description' =>
                                $equipement->description,

                            'is_active' =>
                                $equipement->is_active,
                        ]
                    );
                },
                3
            );


            return redirect()
                ->route(
                    'equipements.index'
                )
                ->with(
                    'success',
                    'L’équipement a été ajouté au catalogue.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur création équipement',
                [
                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()
                ->withInput()
                ->withErrors([
                    'equipement' =>
                        'Impossible d’ajouter cet équipement pour le moment.',
                ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit(
        Request $request,
        Equipement $equipement
    ) {
        $this->verifierAdministrateur($request);

        return view(
            'equipements.edit',
            compact(
                'equipement'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | METTRE À JOUR
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Equipement $equipement
    ) {
        $this->verifierAdministrateur($request);


        $request->merge([
            'code' =>
                strtoupper(
                    trim(
                        (string) $request
                            ->input('code')
                    )
                ),
        ]);


        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'equipements',
                    'code'
                )->ignore(
                    $equipement->id
                ),
            ],

            'nom' => [
                'required',
                'string',
                'max:150',
            ],

            'categorie' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);


        try {
            DB::transaction(
                function () use (
                    $equipement,
                    $validated
                ) {
                    $equipement =
                        Equipement::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $equipement->id
                            );


                    $ancienEtat = [
                        'code' =>
                            $equipement->code,

                        'nom' =>
                            $equipement->nom,

                        'categorie' =>
                            $equipement->categorie,

                        'description' =>
                            $equipement->description,

                        'is_active' =>
                            $equipement->is_active,
                    ];


                    $equipement->update([
                        'code' =>
                            $validated['code'],

                        'nom' =>
                            trim(
                                $validated['nom']
                            ),

                        'categorie' =>
                            !empty(
                                $validated['categorie']
                            )
                                ? trim(
                                    $validated['categorie']
                                )
                                : null,

                        'description' =>
                            !empty(
                                $validated['description']
                            )
                                ? trim(
                                    $validated['description']
                                )
                                : null,
                    ]);


                    AuditLog::enregistrer(
                        action:
                            'equipement_modification',

                        entityType:
                            'equipement',

                        entityId:
                            $equipement->id,

                        oldValues:
                            $ancienEtat,

                        newValues: [
                            'code' =>
                                $equipement->code,

                            'nom' =>
                                $equipement->nom,

                            'categorie' =>
                                $equipement->categorie,

                            'description' =>
                                $equipement->description,

                            'is_active' =>
                                $equipement->is_active,
                        ]
                    );
                },
                3
            );


            return redirect()
                ->route(
                    'equipements.index'
                )
                ->with(
                    'success',
                    'L’équipement a été mis à jour.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur modification équipement',
                [
                    'equipement_id' =>
                        $equipement->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()
                ->withInput()
                ->withErrors([
                    'equipement' =>
                        'Impossible de modifier cet équipement.',
                ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVER / DÉSACTIVER
    |--------------------------------------------------------------------------
    */

    public function toggle(
        Request $request,
        Equipement $equipement
    ) {
        $this->verifierAdministrateur($request);


        try {
            DB::transaction(
                function () use (
                    $equipement
                ) {
                    $equipement =
                        Equipement::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $equipement->id
                            );


                    $ancienEtat = [
                        'is_active' =>
                            $equipement->is_active,
                    ];


                    $equipement->update([
                        'is_active' =>
                            !$equipement->is_active,
                    ]);


                    AuditLog::enregistrer(
                        action:
                            $equipement->is_active
                                ? 'equipement_activation'
                                : 'equipement_desactivation',

                        entityType:
                            'equipement',

                        entityId:
                            $equipement->id,

                        oldValues:
                            $ancienEtat,

                        newValues: [
                            'is_active' =>
                                $equipement->is_active,

                            'code' =>
                                $equipement->code,

                            'nom' =>
                                $equipement->nom,
                        ]
                    );
                },
                3
            );


            /*
             * Le modèle passé à la méthode a été instancié
             * avant la transaction. On recharge son état
             * pour afficher le bon message.
             */
            $equipement->refresh();


            return back()->with(
                'success',
                $equipement->is_active
                    ? 'L’équipement est maintenant actif.'
                    : 'L’équipement a été désactivé.'
            );

        } catch (Throwable $e) {
            Log::error(
                'Erreur changement statut équipement',
                [
                    'equipement_id' =>
                        $equipement->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()->withErrors([
                'equipement' =>
                    'Impossible de modifier le statut de cet équipement.',
            ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | ÉQUIPEMENTS D'UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function ambulance(
        Request $request,
        Ambulance $ambulance
    ) {
        $this->verifierAdministrateur($request);


        $affectations = DB::table(
            'ambulance_equipement'
        )
            ->where(
                'ambulance_id',
                $ambulance->id
            )
            ->get()
            ->keyBy(
                'equipement_id'
            );


        $idsAffectes = $affectations
            ->keys()
            ->map(
                fn ($id) =>
                    (int) $id
            )
            ->values()
            ->all();


        /*
         * On affiche :
         *
         * - tous les équipements actifs ;
         * - les équipements inactifs déjà présents
         *   dans l'ambulance.
         */
        $equipements = Equipement::query()
            ->where(
                function (Builder $query) use ($idsAffectes) {
                    $query->where(
                        'is_active',
                        true
                    );


                    if (!empty($idsAffectes)) {
                        $query->orWhereIn(
                            'id',
                            $idsAffectes
                        );
                    }
                }
            )
            ->orderBy('categorie')
            ->orderBy('nom')
            ->get();


        return view(
            'equipements.ambulance',
            compact(
                'ambulance',
                'equipements',
                'affectations'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | METTRE À JOUR L'ÉQUIPEMENT D'UNE AMBULANCE
    |--------------------------------------------------------------------------
    */

    public function updateAmbulance(
        Request $request,
        Ambulance $ambulance
    ) {
        $this->verifierAdministrateur($request);


        $validated = $request->validate([
            'equipements' => [
                'nullable',
                'array',
            ],

            'equipements.*.quantite' => [
                'nullable',
                'integer',
                'min:0',
                'max:10000',
            ],

            'equipements.*.etat' => [
                'nullable',
                'string',
                'max:30',
            ],
        ]);


        $donnees =
            $validated['equipements']
            ?? [];


        try {
            DB::transaction(
                function () use (
                    $ambulance,
                    $donnees
                ) {
                    $ambulance = Ambulance::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $ambulance->id
                        );


                    /*
                     * État avant modification.
                     */
                    $ancienEquipement =
                        DB::table(
                            'ambulance_equipement'
                        )
                            ->where(
                                'ambulance_id',
                                $ambulance->id
                            )
                            ->orderBy(
                                'equipement_id'
                            )
                            ->get([
                                'equipement_id',
                                'quantite',
                                'etat',
                            ])
                            ->map(
                                fn ($ligne) => [
                                    'equipement_id' =>
                                        (int) $ligne
                                            ->equipement_id,

                                    'quantite' =>
                                        (int) $ligne
                                            ->quantite,

                                    'etat' =>
                                        $ligne->etat,
                                ]
                            )
                            ->values()
                            ->all();


                    /*
                     * IDs actuellement affectés.
                     */
                    $idsActuels =
                        collect(
                            $ancienEquipement
                        )
                            ->pluck(
                                'equipement_id'
                            )
                            ->map(
                                fn ($id) =>
                                    (int) $id
                            )
                            ->all();


                    /*
                     * IDs envoyés par le formulaire.
                     */
                    $idsDemandes =
                        collect(
                            array_keys(
                                $donnees
                            )
                        )
                            ->map(
                                fn ($id) =>
                                    (int) $id
                            )
                            ->filter(
                                fn ($id) =>
                                    $id > 0
                            )
                            ->unique()
                            ->values()
                            ->all();


                    /*
                     * Équipements autorisés :
                     *
                     * - actifs dans le catalogue ;
                     * - OU déjà présents dans l'ambulance.
                     */
                    $idsValides =
                        Equipement::query()
                            ->whereIn(
                                'id',
                                $idsDemandes
                            )
                            ->where(
                                function (Builder $query) use ($idsActuels) {
                                    $query->where(
                                        'is_active',
                                        true
                                    );


                                    if (
                                        !empty(
                                            $idsActuels
                                        )
                                    ) {
                                        $query->orWhereIn(
                                            'id',
                                            $idsActuels
                                        );
                                    }
                                }
                            )
                            ->pluck('id')
                            ->map(
                                fn ($id) =>
                                    (int) $id
                            )
                            ->all();


                    $lignesConservees = [];


                    foreach (
                        $idsValides
                        as $equipementId
                    ) {
                        $ligne =
                            $donnees[$equipementId]
                            ??
                            $donnees[
                                (string) $equipementId
                            ]
                            ??
                            [];


                        $quantite =
                            (int) (
                                $ligne['quantite']
                                ?? 0
                            );


                        /*
                         * Quantité 0 :
                         * équipement retiré.
                         */
                        if ($quantite <= 0) {
                            continue;
                        }


                        $etat = trim(
                            (string) (
                                $ligne['etat']
                                ?? 'operationnel'
                            )
                        );


                        if ($etat === '') {
                            $etat =
                                'operationnel';
                        }


                        DB::table(
                            'ambulance_equipement'
                        )->updateOrInsert(
                            [
                                'ambulance_id' =>
                                    $ambulance->id,

                                'equipement_id' =>
                                    $equipementId,
                            ],
                            [
                                'quantite' =>
                                    $quantite,

                                'etat' =>
                                    $etat,
                            ]
                        );


                        $lignesConservees[] =
                            $equipementId;
                    }


                    /*
                     * Supprimer les équipements retirés.
                     */
                    $suppression = DB::table(
                        'ambulance_equipement'
                    )
                        ->where(
                            'ambulance_id',
                            $ambulance->id
                        );


                    if (
                        !empty(
                            $lignesConservees
                        )
                    ) {
                        $suppression->whereNotIn(
                            'equipement_id',
                            $lignesConservees
                        );
                    }


                    $suppression->delete();


                    /*
                     * État après modification.
                     */
                    $nouvelEquipement =
                        DB::table(
                            'ambulance_equipement'
                        )
                            ->where(
                                'ambulance_id',
                                $ambulance->id
                            )
                            ->orderBy(
                                'equipement_id'
                            )
                            ->get([
                                'equipement_id',
                                'quantite',
                                'etat',
                            ])
                            ->map(
                                fn ($ligne) => [
                                    'equipement_id' =>
                                        (int) $ligne
                                            ->equipement_id,

                                    'quantite' =>
                                        (int) $ligne
                                            ->quantite,

                                    'etat' =>
                                        $ligne->etat,
                                ]
                            )
                            ->values()
                            ->all();


                    /*
                     * Ne créer un audit que si quelque
                     * chose a réellement changé.
                     */
                    if (
                        $ancienEquipement
                        !==
                        $nouvelEquipement
                    ) {
                        AuditLog::enregistrer(
                            action:
                                'ambulance_equipements_modification',

                            entityType:
                                'ambulance',

                            entityId:
                                $ambulance->id,

                            oldValues: [
                                'equipements' =>
                                    $ancienEquipement,
                            ],

                            newValues: [
                                'equipements' =>
                                    $nouvelEquipement,
                            ]
                        );
                    }
                },
                3
            );


            return redirect()
                ->route(
                    'equipements.ambulance',
                    $ambulance
                )
                ->with(
                    'success',
                    'L’équipement embarqué a été mis à jour.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur équipement ambulance',
                [
                    'ambulance_id' =>
                        $ambulance->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );


            return back()
                ->withInput()
                ->withErrors([
                    'equipement' =>
                        'Impossible de mettre à jour les équipements de cette ambulance.',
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