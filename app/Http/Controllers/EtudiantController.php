<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Http\Resources\AlerteResource;
use App\Http\Resources\EtudiantResource;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Throwable;

class EtudiantController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->autoriserAdministration(
            $request->user()
        );

        $query =
            Etudiant::query()
                ->with('user');

        /*
        |--------------------------------------------------------------------------
        | RECHERCHE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search =
                mb_strtolower(
                    trim(
                        (string) $request->input(
                            'search'
                        )
                    )
                );

            if ($search !== '') {
                $like =
                    '%' . $search . '%';

                $query->where(
                    function ($query) use ($like) {
                        $query
                            ->whereRaw(
                                'LOWER(nom) LIKE ?',
                                [$like]
                            )
                            ->orWhereRaw(
                                'LOWER(prenom) LIKE ?',
                                [$like]
                            )
                            ->orWhereRaw(
                                'LOWER(code_permanent) LIKE ?',
                                [$like]
                            )
                            ->orWhereHas(
                                'user',
                                function ($query) use ($like) {
                                    $query
                                        ->whereRaw(
                                            'LOWER(email) LIKE ?',
                                            [$like]
                                        )
                                        ->orWhereRaw(
                                            "LOWER(COALESCE(telephone, '')) LIKE ?",
                                            [$like]
                                        );
                                }
                            );
                    }
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CLASSE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('classe')) {
            $query->where(
                'classe',
                $request->input('classe')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILIÈRE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('filiere')) {
            $query->where(
                'filiere',
                $request->input('filiere')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STATUT DU COMPTE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut_compte')) {
            switch (
                $request->input(
                    'statut_compte'
                )
            ) {
                case 'actif':

                    $query->whereHas(
                        'user',
                        function ($query) {
                            $query->where(
                                'is_active',
                                true
                            );
                        }
                    );

                    break;

                case 'inactif':

                    $query->whereHas(
                        'user',
                        function ($query) {
                            $query->where(
                                'is_active',
                                false
                            );
                        }
                    );

                    break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $etudiants =
            $query
                ->latest('created_at')
                ->paginate(15)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        $stats =
            $this->calculerStatistiques();

        /*
        |--------------------------------------------------------------------------
        | RÉFÉRENTIELS
        |--------------------------------------------------------------------------
        */

        $referentiels =
            $this
                ->referentielsAcademiques();

        $classes =
            $referentiels['classes'];

        $filieres =
            $referentiels['filieres'];

        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        */

       if ($this->veutJson($request)) {
    return response()->json([
        'success' =>
            true,

        'data' => [
            'etudiants' =>
                EtudiantResource::collection(
                    $etudiants
                        ->getCollection()
                )->resolve(
                    $request
                ),

            'pagination' => [
                'current_page' =>
                    $etudiants
                        ->currentPage(),

                'last_page' =>
                    $etudiants
                        ->lastPage(),

                'per_page' =>
                    $etudiants
                        ->perPage(),

                'total' =>
                    $etudiants
                        ->total(),
            ],

            'stats' =>
                $stats,

            'classes' =>
                $classes,

            'filieres' =>
                $filieres,
        ],
    ]);
}

        /*
        |--------------------------------------------------------------------------
        | WEB
        |--------------------------------------------------------------------------
        */

        return view(
            'etudiant.index',
            compact(
                'etudiants',
                'stats',
                'classes',
                'filieres'
            )
        );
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
        $etudiant =
            Etudiant::query()
                ->with('user')
                ->findOrFail($id);

        $this->autoriserConsultation(
            $request->user(),
            $etudiant
        );

        /*
        |--------------------------------------------------------------------------
        | ALERTES COMME VICTIME
        |--------------------------------------------------------------------------
        |
        | V2 :
        |     victime_etudiant_id
        |
        | Fallback V1 :
        |     etudiant_id uniquement lorsque victime_etudiant_id
        |     n'est pas renseigné.
        |
        */

        $alertesVictime =
            $this
                ->alertesVictimeQuery(
                    $etudiant->id
                )
                ->orderByDesc(
                    'date_heure'
                )
                ->orderByDesc('id')
                ->limit(10)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | ALERTES SIGNALÉES
        |--------------------------------------------------------------------------
        */

        $alertesSignalees =
            $etudiant->user_id
                ? Alerte::query()
                    ->where(
                        'demandeur_user_id',
                        $etudiant->user_id
                    )
                    ->orderByDesc(
                        'date_heure'
                    )
                    ->orderByDesc('id')
                    ->limit(10)
                    ->get()
                : collect();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES PERSONNELLES
        |--------------------------------------------------------------------------
        */

        $stats = [
            'victime' =>
                $this
                    ->alertesVictimeQuery(
                        $etudiant->id
                    )
                    ->count(),

            'signalees' =>
                $etudiant->user_id
                    ? Alerte::query()
                        ->where(
                            'demandeur_user_id',
                            $etudiant->user_id
                        )
                        ->count()
                    : 0,

            'en_cours' =>
                $this
                    ->alertesVictimeQuery(
                        $etudiant->id
                    )
                    ->where(
                        function ($query) {
                            /*
                             * Workflow V2.
                             */
                            $query
                                ->where(
                                    function ($query) {
                                        $query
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

                                /*
                                 * Compatibilité V1.
                                 */
                                ->orWhere(
                                    function ($query) {
                                        $query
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
                    ->count(),

            'cloturees' =>
                $this
                    ->alertesVictimeQuery(
                        $etudiant->id
                    )
                    ->where(
                        function ($query) {
                            $query
                                ->where(
                                    'statut_v2',
                                    'cloturee'
                                )
                                ->orWhere(
                                    function ($query) {
                                        $query
                                            ->whereNull(
                                                'statut_v2'
                                            )
                                            ->where(
                                                'statut',
                                                'terminee'
                                            );
                                    }
                                );
                        }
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
                'success' =>
                    true,

                'data' => [
                    'etudiant' =>
    (new EtudiantResource(
        $etudiant
    ))->resolve(
        $request
    ),

'alertes_victime' =>
    AlerteResource::collection(
        $alertesVictime
    )->resolve(
        $request
    ),

'alertes_signalees' =>
    AlerteResource::collection(
        $alertesSignalees
    )->resolve(
        $request
    ),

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
            'etudiant.show',
            compact(
                'etudiant',
                'alertesVictime',
                'alertesSignalees',
                'stats'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create(
        Request $request
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        $referentiels =
            $this
                ->referentielsAcademiques();

        $classes =
            $referentiels['classes'];

        $filieres =
            $referentiels['filieres'];

        return view(
            'etudiant.create',
            compact(
                'classes',
                'filieres'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        /*
        |--------------------------------------------------------------------------
        | NORMALISATION
        |--------------------------------------------------------------------------
        */

        $request->merge([
            'email' =>
                mb_strtolower(
                    trim(
                        (string) $request->input(
                            'email'
                        )
                    )
                ),

            'code_permanent' =>
                mb_strtoupper(
                    trim(
                        (string) $request->input(
                            'code_permanent'
                        )
                    )
                ),
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $validator =
            Validator::make(
                $request->all(),
                [
                    'nom' => [
                        'required',
                        'string',
                        'max:255',
                    ],

                    'prenom' => [
                        'required',
                        'string',
                        'max:255',
                    ],

                    'code_permanent' => [
                        'required',
                        'string',
                        'max:20',

                        Rule::unique(
                            'etudiants',
                            'code_permanent'
                        ),
                    ],

                    'email' => [
                        'required',
                        'email',
                        'max:255',

                        Rule::unique(
                            'users',
                            'email'
                        ),
                    ],

                    'telephone' => [
                        'nullable',
                        'string',
                        'max:20',
                    ],

                    'classe' => [
                        'nullable',
                        'string',
                        'max:100',
                    ],

                    'filiere' => [
                        'nullable',
                        'string',
                        'max:100',
                    ],

                    'date_naissance' => [
                        'nullable',
                        'date',
                        'before_or_equal:today',
                    ],

                    'lieu_naissance' => [
                        'nullable',
                        'string',
                        'max:255',
                    ],

                    'adresse' => [
                        'nullable',
                        'string',
                        'max:1000',
                    ],

                    'contact_urgence' => [
                        'nullable',
                        'string',
                        'max:20',
                    ],

                    'password' => [
                        'required',
                        'string',
                        'confirmed',
                         PasswordRule::min(12)
        ->letters()
        ->mixedCase()
        ->numbers(),
                    ],
                ]
            );

        if ($validator->fails()) {
            return $this->reponseValidation(
                $request,
                $validator
            );
        }

        try {
            $validated =
                $validator->validated();

            $etudiant =
                DB::transaction(
                    function () use (
                        $validated
                    ) {
                        /*
                        |--------------------------------------------------------------------------
                        | USER
                        |--------------------------------------------------------------------------
                        */

                        $user =
                            new User();

                        $user->name =
                            trim(
                                $validated['prenom']
                                . ' '
                                . $validated['nom']
                            );

                        $user->email =
                            $validated['email'];

                        $user->telephone =
                            $validated['telephone']
                            ?? null;

                        $user->password =
                            Hash::make(
                                $validated['password']
                            );

                        $user->role =
                            'etudiant';

                        $user->is_active =
                            true;

                        $user->save();

                        /*
                        |--------------------------------------------------------------------------
                        | ÉTUDIANT
                        |--------------------------------------------------------------------------
                        */

                        $etudiant =
                            new Etudiant();

                        $etudiant->user_id =
                            $user->id;

                        $etudiant->nom =
                            trim(
                                $validated['nom']
                            );

                        $etudiant->prenom =
                            trim(
                                $validated['prenom']
                            );

                        $etudiant->code_permanent =
                            $validated[
                                'code_permanent'
                            ];

                        /*
                         * Compatibilité avec les colonnes
                         * de contact encore présentes
                         * dans etudiants.
                         */
                        $etudiant->email =
                            $validated['email'];

                        $etudiant->telephone =
                            $validated['telephone']
                            ?? null;

                        $etudiant->classe =
                            $validated['classe']
                            ?? null;

                        $etudiant->filiere =
                            $validated['filiere']
                            ?? null;

                        $etudiant->date_naissance =
                            $validated['date_naissance']
                            ?? null;

                        $etudiant->lieu_naissance =
                            $validated['lieu_naissance']
                            ?? null;

                        $etudiant->adresse =
                            $validated['adresse']
                            ?? null;

                        $etudiant->contact_urgence =
                            $validated[
                                'contact_urgence'
                            ]
                            ?? null;

                        $etudiant->save();

                        return $etudiant;
                    },
                    attempts: 3
                );

            $etudiant->load('user');

            /*
            |--------------------------------------------------------------------------
            | API
            |--------------------------------------------------------------------------
            */

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Étudiant créé avec succès.',
'data' =>
    (new EtudiantResource(
        $etudiant
    ))->resolve(
        $request
    ),
                ], 201);
            }

            /*
            |--------------------------------------------------------------------------
            | WEB
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'etudiants.show',
                    $etudiant->id
                )
                ->with(
                    'success',
                    'Étudiant '
                    . $etudiant->prenom
                    . ' '
                    . $etudiant->nom
                    . ' créé avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Création étudiant impossible',
                [
                    'admin_user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->reponseErreur(
                $request,
                'Impossible de créer l’étudiant.',
                500
            );
        }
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
        $etudiant =
            Etudiant::query()
                ->with('user')
                ->findOrFail($id);

        $this->autoriserConsultation(
            $request->user(),
            $etudiant
        );

        $referentiels =
            $this
                ->referentielsAcademiques();

        $classes =
            $referentiels['classes'];

        $filieres =
            $referentiels['filieres'];

        return view(
            'etudiant.edit',
            compact(
                'etudiant',
                'classes',
                'filieres'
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
        $etudiant =
            Etudiant::query()
                ->with('user')
                ->findOrFail($id);

        $user =
            $request->user();

        $this->autoriserConsultation(
            $user,
            $etudiant
        );

        $isAdmin =
            $user->isAdmin();

        /*
|--------------------------------------------------------------------------
| CHANGEMENT D'EMAIL ÉTUDIANT
|--------------------------------------------------------------------------
|
| Un étudiant doit changer son adresse e-mail depuis /profil,
| où le mot de passe actuel est exigé si l'adresse change.
|
| On accepte néanmoins que l'ancien formulaire renvoie
| simplement la même adresse.
|
*/

if (
    !$isAdmin
    &&
    $request->filled(
        'email'
    )
) {
    $emailDemandee =
        mb_strtolower(
            trim(
                (string)
                $request->input(
                    'email'
                )
            )
        );

    $emailActuelle =
        mb_strtolower(
            trim(
                (string)
                $etudiant
                    ->user
                    ?->email
            )
        );

    if (
        $emailDemandee
        !==
        $emailActuelle
    ) {
        $message =
            'Pour modifier votre adresse e-mail, utilisez la page Mon profil et confirmez votre mot de passe actuel.';

        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    $message,

                'errors' => [
                    'email' => [
                        $message,
                    ],
                ],
            ], 422);
        }

        return back()
            ->withErrors([
                'email' =>
                    $message,
            ])
            ->withInput();
    }
}    

        /*
        |--------------------------------------------------------------------------
        | NORMALISATION
        |--------------------------------------------------------------------------
        */

        if ($request->filled('email')) {
            $request->merge([
                'email' =>
                    mb_strtolower(
                        trim(
                            (string) $request->input(
                                'email'
                            )
                        )
                    ),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | RÈGLES COMMUNES
        |--------------------------------------------------------------------------
        */

        $rules = [
    'email' => [
        'sometimes',
        'required',
        'email',
        'max:255',

        Rule::unique(
            'users',
            'email'
        )->ignore(
            $etudiant->user_id
        ),
    ],

    'telephone' => [
        'nullable',
        'string',
        'max:20',
    ],

    'adresse' => [
        'nullable',
        'string',
        'max:1000',
    ],

    'contact_urgence' => [
        'nullable',
        'string',
        'max:20',
    ],
];

        /*
        |--------------------------------------------------------------------------
        | RÈGLES ADMIN
        |--------------------------------------------------------------------------
        */

        if ($isAdmin) {
    $rules = array_merge(
        $rules,
        [
            'nom' => [
                'required',
                'string',
                'max:255',
            ],

            'prenom' => [
                'required',
                'string',
                'max:255',
            ],

            'classe' => [
                'nullable',
                'string',
                'max:100',
            ],

            'filiere' => [
                'nullable',
                'string',
                'max:100',
            ],

            'date_naissance' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'lieu_naissance' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],

            /*
             * Seul l'administrateur peut utiliser
             * ce contrôleur pour réinitialiser un mot de passe.
             *
             * L'étudiant doit utiliser /profil/password.
             */
            'password' => [
                'nullable',
                'string',
                'confirmed',
                 PasswordRule::min(12)
        ->letters()
        ->mixedCase()
        ->numbers(),
            ],
        ]
    );

} else {
    /*
     * Défense contre une tentative directe
     * PUT /etudiants/{id} avec password.
     */
    $rules['password'] = [
        'prohibited',
    ];

    $rules['password_confirmation'] = [
        'prohibited',
    ];
}

        $validator =
            Validator::make(
                $request->all(),
                $rules
            );

        if ($validator->fails()) {
            return $this->reponseValidation(
                $request,
                $validator
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DÉSACTIVATION
        |--------------------------------------------------------------------------
        */

        if (
            $isAdmin
            &&
            $request->has('is_active')
            &&
            !$request->boolean(
                'is_active'
            )
            &&
            $etudiant->user?->is_active
            &&
            $this->aUneAlerteActive(
                $etudiant
            )
        ) {
            $message =
                'Impossible de désactiver ce compte tant qu’une alerte liée à cet étudiant est encore active.';

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        $message,
                ], 409);
            }

            return back()
                ->withErrors([
                    'is_active' =>
                        $message,
                ])
                ->withInput();
        }

        try {
            $validated =
                $validator->validated();

            DB::transaction(
                function () use (
                    $etudiant,
                    $validated,
                    $isAdmin
                ) {
                    /*
                    |--------------------------------------------------------------------------
                    | VERROUILLAGE
                    |--------------------------------------------------------------------------
                    */

                    $lockedEtudiant =
                        Etudiant::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $etudiant->id
                            );

                    $account =
                        User::query()
                            ->lockForUpdate()
                            ->findOrFail(
                                $lockedEtudiant
                                    ->user_id
                            );

                    /*
                    |--------------------------------------------------------------------------
                    | DONNÉES ADMINISTRATIVES
                    |--------------------------------------------------------------------------
                    */

                    if ($isAdmin) {
                        $lockedEtudiant->nom =
                            trim(
                                $validated['nom']
                            );

                        $lockedEtudiant->prenom =
                            trim(
                                $validated['prenom']
                            );

                        $lockedEtudiant->classe =
                            $validated['classe']
                            ?? null;

                        $lockedEtudiant->filiere =
                            $validated['filiere']
                            ?? null;

                        $lockedEtudiant
                            ->date_naissance =
                            $validated[
                                'date_naissance'
                            ]
                            ?? null;

                        $lockedEtudiant
                            ->lieu_naissance =
                            $validated[
                                'lieu_naissance'
                            ]
                            ?? null;

                        $account->name =
                            trim(
                                $lockedEtudiant->prenom
                                . ' '
                                . $lockedEtudiant->nom
                            );

                        if (
                            array_key_exists(
                                'is_active',
                                $validated
                            )
                        ) {
                            $account->is_active =
                                (bool) $validated[
                                    'is_active'
                                ];
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | EMAIL
                    |--------------------------------------------------------------------------
                    */

                    if (
                        array_key_exists(
                            'email',
                            $validated
                        )
                    ) {
                        $account->email =
                            $validated['email'];

                        $lockedEtudiant->email =
                            $validated['email'];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | TÉLÉPHONE
                    |--------------------------------------------------------------------------
                    */

                    if (
                        array_key_exists(
                            'telephone',
                            $validated
                        )
                    ) {
                        $telephone =
                            $validated['telephone']
                            ?: null;

                        $account->telephone =
                            $telephone;

                        $lockedEtudiant->telephone =
                            $telephone;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ADRESSE
                    |--------------------------------------------------------------------------
                    */

                    if (
                        array_key_exists(
                            'adresse',
                            $validated
                        )
                    ) {
                        $lockedEtudiant->adresse =
                            $validated['adresse']
                            ?: null;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | CONTACT URGENCE
                    |--------------------------------------------------------------------------
                    */

                    if (
                        array_key_exists(
                            'contact_urgence',
                            $validated
                        )
                    ) {
                        $lockedEtudiant
                            ->contact_urgence =
                            $validated[
                                'contact_urgence'
                            ]
                            ?: null;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | MOT DE PASSE
                    |--------------------------------------------------------------------------
                    */

                    $passwordChanged =
    !empty(
        $validated['password']
        ?? null
    );

if ($passwordChanged) {
    $account->password =
        Hash::make(
            $validated['password']
        );

    /*
     * Invalidation remember-me.
     */
    $account->remember_token =
        Str::random(60);
}

                    /*
                     * Le rôle ne doit jamais pouvoir
                     * être changé par ce formulaire.
                     */
                    $account->role =
                        'etudiant';

                    $account->save();

                    $lockedEtudiant->save();

                    /*
|--------------------------------------------------------------------------
| RÉVOCATION DES ACCÈS
|--------------------------------------------------------------------------
|
| Mot de passe réinitialisé par un administrateur
| ou compte désactivé :
|
| - tokens Sanctum révoqués ;
| - sessions web supprimées.
|
*/

$compteDesactive =
    array_key_exists(
        'is_active',
        $validated
    )
    &&
    !$account->is_active;

if (
    $passwordChanged
    ||
    $compteDesactive
) {
    $account
        ->tokens()
        ->delete();

    if (
        config('session.driver')
        === 'database'
    ) {
        DB::table(
            config(
                'session.table',
                'sessions'
            )
        )
            ->where(
                'user_id',
                $account->id
            )
            ->delete();
    }
}
                },
                attempts: 3
            );

            $etudiant
                ->refresh()
                ->load('user');

            /*
            |--------------------------------------------------------------------------
            | API
            |--------------------------------------------------------------------------
            */

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Étudiant mis à jour avec succès.',

                    'data' =>
                        $etudiant,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | WEB
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'etudiants.show',
                    $etudiant->id
                )
                ->with(
                    'success',
                    'Informations de l’étudiant mises à jour avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Mise à jour étudiant impossible',
                [
                    'etudiant_id' =>
                        $etudiant->id,

                    'user_id' =>
                        $request->user()?->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->reponseErreur(
                $request,
                'Impossible de mettre à jour l’étudiant.',
                500
            );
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
        $this->autoriserAdministration(
            $request->user()
        );

        $etudiant =
            Etudiant::query()
                ->with('user')
                ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | HISTORIQUE COMME VICTIME
        |--------------------------------------------------------------------------
        */

        $aDesAlertesCommeVictime =
            $this
                ->alertesVictimeQuery(
                    $etudiant->id
                )
                ->exists();

        /*
        |--------------------------------------------------------------------------
        | HISTORIQUE COMME DEMANDEUR
        |--------------------------------------------------------------------------
        */

        $aDesAlertesSignalees =
            $etudiant->user_id
                ? Alerte::query()
                    ->where(
                        'demandeur_user_id',
                        $etudiant->user_id
                    )
                    ->exists()
                : false;

        /*
        |--------------------------------------------------------------------------
        | CONSERVATION DE LA TRAÇABILITÉ
        |--------------------------------------------------------------------------
        */

        if (
            $aDesAlertesCommeVictime
            ||
            $aDesAlertesSignalees
        ) {
            $message =
                'Cet étudiant possède un historique d’alertes. '
                . 'Son profil ne peut pas être supprimé ; '
                . 'désactivez plutôt son compte.';

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        $message,
                ], 409);
            }

            return back()
                ->with(
                    'error',
                    $message
                );
        }

        try {
            $nom =
                trim(
                    $etudiant->prenom
                    . ' '
                    . $etudiant->nom
                );

            DB::transaction(
                function () use (
                    $etudiant
                ) {
                    $user =
                        $etudiant->user;

                    /*
                     * Suppression explicite du profil
                     * avant celle du compte.
                     */
                    $etudiant->delete();

                    $user?->delete();
                },
                attempts: 3
            );

            /*
            |--------------------------------------------------------------------------
            | API
            |--------------------------------------------------------------------------
            */

            if ($this->veutJson($request)) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        'Étudiant supprimé avec succès.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | WEB
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route(
                    'etudiants.index'
                )
                ->with(
                    'success',
                    'Étudiant '
                    . $nom
                    . ' supprimé avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Suppression étudiant impossible',
                [
                    'etudiant_id' =>
                        $etudiant->id,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return $this->reponseErreur(
                $request,
                'Impossible de supprimer cet étudiant.',
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES API
    |--------------------------------------------------------------------------
    */

    public function statistiques(
        Request $request
    ) {
        $this->autoriserAdministration(
            $request->user()
        );

        return response()->json([
            'success' =>
                true,

            'data' =>
                $this
                    ->calculerStatistiques(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ALERTES COMME VICTIME
    |--------------------------------------------------------------------------
    */

    private function alertesVictimeQuery(
        int $etudiantId
    ) {
        return Alerte::query()
            ->where(
                function ($query) use (
                    $etudiantId
                ) {
                    /*
                     * V2.
                     */
                    $query->where(
                        'victime_etudiant_id',
                        $etudiantId
                    );

                    /*
                     * Compatibilité V1.
                     */
                    $query->orWhere(
                        function ($query) use (
                            $etudiantId
                        ) {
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
    | ALERTE ACTIVE
    |--------------------------------------------------------------------------
    */

    private function aUneAlerteActive(
        Etudiant $etudiant
    ): bool {
        /*
        |--------------------------------------------------------------------------
        | COMME VICTIME
        |--------------------------------------------------------------------------
        */

        $commeVictime =
            $this
                ->alertesVictimeQuery(
                    $etudiant->id
                )
                ->where(
                    function ($query) {
                        $query
                            /*
                             * V2.
                             */
                            ->where(
                                function ($query) {
                                    $query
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

                            /*
                             * V1.
                             */
                            ->orWhere(
                                function ($query) {
                                    $query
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
                ->exists();

        if ($commeVictime) {
            return true;
        }

        if (!$etudiant->user_id) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | COMME DEMANDEUR
        |--------------------------------------------------------------------------
        */

        return Alerte::query()
            ->where(
                'demandeur_user_id',
                $etudiant->user_id
            )
            ->where(
                function ($query) {
                    $query
                        ->where(
                            function ($query) {
                                $query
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
                            function ($query) {
                                $query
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
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    private function calculerStatistiques(): array
    {
        return [
            'total' =>
                Etudiant::query()
                    ->count(),

            'actifs' =>
                Etudiant::query()
                    ->whereHas(
                        'user',
                        function ($query) {
                            $query->where(
                                'is_active',
                                true
                            );
                        }
                    )
                    ->count(),

            'inactifs' =>
                Etudiant::query()
                    ->whereHas(
                        'user',
                        function ($query) {
                            $query->where(
                                'is_active',
                                false
                            );
                        }
                    )
                    ->count(),

            'par_classe' =>
                Etudiant::query()
                    ->select(
                        'classe',
                        DB::raw(
                            'COUNT(*) AS total'
                        )
                    )
                    ->whereNotNull(
                        'classe'
                    )
                    ->where(
                        'classe',
                        '<>',
                        ''
                    )
                    ->groupBy(
                        'classe'
                    )
                    ->orderBy(
                        'classe'
                    )
                    ->get(),

            'par_filiere' =>
                Etudiant::query()
                    ->select(
                        'filiere',
                        DB::raw(
                            'COUNT(*) AS total'
                        )
                    )
                    ->whereNotNull(
                        'filiere'
                    )
                    ->where(
                        'filiere',
                        '<>',
                        ''
                    )
                    ->groupBy(
                        'filiere'
                    )
                    ->orderBy(
                        'filiere'
                    )
                    ->get(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RÉFÉRENTIELS ACADÉMIQUES
    |--------------------------------------------------------------------------
    */

    private function referentielsAcademiques(): array
    {
        return [
            'classes' =>
                Etudiant::query()
                    ->whereNotNull(
                        'classe'
                    )
                    ->where(
                        'classe',
                        '<>',
                        ''
                    )
                    ->distinct()
                    ->orderBy(
                        'classe'
                    )
                    ->pluck(
                        'classe'
                    ),

            'filieres' =>
                Etudiant::query()
                    ->whereNotNull(
                        'filiere'
                    )
                    ->where(
                        'filiere',
                        '<>',
                        ''
                    )
                    ->distinct()
                    ->orderBy(
                        'filiere'
                    )
                    ->pluck(
                        'filiere'
                    ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATION ADMINISTRATION
    |--------------------------------------------------------------------------
    */

    private function autoriserAdministration(
        ?User $user
    ): void {
        if (
            !$user
            ||
            !$user->isAdmin()
        ) {
            abort(
                403,
                'Accès réservé aux administrateurs.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AUTORISATION CONSULTATION / MODIFICATION
    |--------------------------------------------------------------------------
    */

    private function autoriserConsultation(
        ?User $user,
        Etudiant $etudiant
    ): void {
        if (!$user) {
            abort(403);
        }

        /*
         * Administrateur.
         */
        if ($user->isAdmin()) {
            return;
        }

        /*
         * Étudiant propriétaire du profil.
         */
        if (
            $user->isEtudiant()
            &&
            (int) $etudiant->user_id
                === (int) $user->id
        ) {
            return;
        }

        abort(
            403,
            'Vous n’avez pas accès à ce profil étudiant.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTECTION API
    |--------------------------------------------------------------------------
    |
    | On ne dépend pas uniquement du header Accept.
    |
    | Une requête vers /api/... doit produire du JSON même si le client
    | n'a pas envoyé explicitement Accept: application/json.
    |
    */

    private function veutJson(
        Request $request
    ): bool {
        return
            $request->is('api/*')
            ||
            $request->expectsJson();
    }

    /*
    |--------------------------------------------------------------------------
    | ERREUR DE VALIDATION WEB / API
    |--------------------------------------------------------------------------
    */

    private function reponseValidation(
        Request $request,
        $validator
    ) {
        if ($this->veutJson($request)) {
            return response()->json([
                'success' =>
                    false,

                'message' =>
                    'Les données fournies sont invalides.',

                'errors' =>
                    $validator->errors(),
            ], 422);
        }

        return back()
            ->withErrors(
                $validator
            )
            ->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | ERREUR WEB / API
    |--------------------------------------------------------------------------
    */

    private function reponseErreur(
        Request $request,
        string $message,
        int $status = 500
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
}