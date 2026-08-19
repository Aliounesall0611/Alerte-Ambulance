<?php

namespace App\Http\Controllers;

use App\Models\AffectationService;
use App\Models\Alerte;
use App\Models\Etudiant;
use App\Models\Intervention;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Throwable;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        /*
         * Valeurs communes.
         */
        $etudiant = null;
        $affectationActive = null;

        $lastLoginAt = $user->last_login_at
            ? Carbon::parse($user->last_login_at)
            : null;

        $photoUrl = $user->photo
            ? asset('storage/photos/' . $user->photo)
            : null;

        /*
         * Statistiques communes au compte.
         */
        $notificationsNonLues = Notification::query()
            ->where('user_id', $user->id)
            ->nonLues()
            ->count();

        /*
         * Les cartes affichées dans le hero seront adaptées
         * automatiquement selon le rôle.
         */
        $profileStats = [];

        /*
        |--------------------------------------------------------------------------
        | ÉTUDIANT
        |--------------------------------------------------------------------------
        */

        if ($user->isEtudiant()) {
            $user->load('etudiant');

            $etudiant = $user->etudiant;

            if ($etudiant) {
                $alertesQuery = $this->alertesEtudiantQuery(
                    $user,
                    $etudiant
                );

                $profileStats = [
                    [
                        'label' => 'Mes alertes',
                        'value' => (clone $alertesQuery)->count(),
                        'icon' => 'bi-bell-fill',
                        'tone' => 'red',
                    ],

                    [
                        'label' => 'En cours',
                        'value' => $this
                            ->alertesActivesQuery(
                                clone $alertesQuery
                            )
                            ->count(),
                        'icon' => 'bi-heart-pulse-fill',
                        'tone' => 'orange',
                    ],

                    [
                        'label' => 'Clôturées',
                        'value' => (clone $alertesQuery)
                            ->where('statut_v2', 'cloturee')
                            ->count(),
                        'icon' => 'bi-check-circle-fill',
                        'tone' => 'green',
                    ],

                    [
                        'label' => 'Notifications',
                        'value' => $notificationsNonLues,
                        'icon' => 'bi-bell',
                        'tone' => 'blue',
                    ],
                ];
            } else {
                $profileStats = [
                    [
                        'label' => 'Mes alertes',
                        'value' => 0,
                        'icon' => 'bi-bell-fill',
                        'tone' => 'red',
                    ],

                    [
                        'label' => 'En cours',
                        'value' => 0,
                        'icon' => 'bi-heart-pulse-fill',
                        'tone' => 'orange',
                    ],

                    [
                        'label' => 'Notifications',
                        'value' => $notificationsNonLues,
                        'icon' => 'bi-bell',
                        'tone' => 'blue',
                    ],
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | AMBULANCIER
        |--------------------------------------------------------------------------
        */

        elseif ($user->isAmbulancier()) {
            $interventionsQuery = Intervention::query()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                );

            /*
             * En V2, l'ambulance actuelle provient de
             * l'affectation de service active.
             */
            $affectationActive = AffectationService::query()
                ->actives()
                ->where(
                    'ambulancier_user_id',
                    $user->id
                )
                ->with('ambulance')
                ->latest('debut_service')
                ->first();

            $profileStats = [
                [
                    'label' => 'Interventions',
                    'value' => (clone $interventionsQuery)->count(),
                    'icon' => 'bi-activity',
                    'tone' => 'purple',
                ],

                [
                    'label' => 'En cours',
                    'value' => (clone $interventionsQuery)
                        ->whereIn(
                            'statut',
                            Intervention::STATUTS_ACTIFS
                        )
                        ->count(),
                    'icon' => 'bi-heart-pulse-fill',
                    'tone' => 'orange',
                ],

                [
                    'label' => 'Terminées',
                    'value' => (clone $interventionsQuery)
                        ->where(
                            'statut',
                            Intervention::STATUT_TERMINEE
                        )
                        ->count(),
                    'icon' => 'bi-check-circle-fill',
                    'tone' => 'green',
                ],

                [
                    'label' => 'Notifications',
                    'value' => $notificationsNonLues,
                    'icon' => 'bi-bell',
                    'tone' => 'blue',
                ],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRATEUR
        |--------------------------------------------------------------------------
        */

        elseif ($user->isAdmin()) {
            $profileStats = [
                [
                    'label' => 'Utilisateurs',
                    'value' => User::count(),
                    'icon' => 'bi-people-fill',
                    'tone' => 'blue',
                ],

                [
                    'label' => 'Alertes actives',
                    'value' => Alerte::query()
                        ->whereNotIn(
                            'statut_v2',
                            [
                                'cloturee',
                                'annulee',
                            ]
                        )
                        ->count(),
                    'icon' => 'bi-heart-pulse-fill',
                    'tone' => 'red',
                ],

                [
                    'label' => 'Interventions',
                    'value' => Intervention::actives()
                        ->count(),
                    'icon' => 'bi-activity',
                    'tone' => 'purple',
                ],

                [
                    'label' => 'Notifications',
                    'value' => $notificationsNonLues,
                    'icon' => 'bi-bell',
                    'tone' => 'orange',
                ],
            ];
        }

        return view(
            'profile',
            compact(
                'user',
                'etudiant',
                'affectationActive',
                'profileStats',
                'lastLoginAt',
                'photoUrl'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MISE À JOUR DES INFORMATIONS
    |--------------------------------------------------------------------------
    */

   public function update(Request $request)
{
    $user =
        $request->user();

    if (!$user) {
        abort(401);
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISATION
    |--------------------------------------------------------------------------
    */

    $email =
        mb_strtolower(
            trim(
                (string) $request->input(
                    'email'
                )
            )
        );

    $telephone =
        $request->filled(
            'telephone'
        )
            ? trim(
                (string) $request->input(
                    'telephone'
                )
            )
            : null;

    $request->merge([
        'email' =>
            $email,

        'telephone' =>
            $telephone,
    ]);

    /*
     * L'adresse e-mail est une donnée sensible.
     *
     * Le mot de passe actuel n'est demandé
     * que si l'adresse e-mail change réellement.
     */
    $emailChange =
        $email !==
        mb_strtolower(
            trim(
                (string) $user->email
            )
        );

    /*
    |--------------------------------------------------------------------------
    | RÈGLES
    |--------------------------------------------------------------------------
    */

    if ($user->isEtudiant()) {
        $rules = [
            'prenom' => [
                'required',
                'string',
                'max:100',
            ],

            'nom' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                Rule::unique(
                    'users',
                    'email'
                )
                    ->ignore(
                        $user->id
                    ),
            ],

            'telephone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'current_password_email' => [
                $emailChange
                    ? 'required'
                    : 'nullable',

                'string',
            ],
        ];

    } else {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                Rule::unique(
                    'users',
                    'email'
                )
                    ->ignore(
                        $user->id
                    ),
            ],

            'telephone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'current_password_email' => [
                $emailChange
                    ? 'required'
                    : 'nullable',

                'string',
            ],
        ];
    }

    $messages = [
        'name.required' =>
            'Le nom est obligatoire.',

        'prenom.required' =>
            'Le prénom est obligatoire.',

        'nom.required' =>
            'Le nom est obligatoire.',

        'email.required' =>
            'L’adresse e-mail est obligatoire.',

        'email.email' =>
            'L’adresse e-mail n’est pas valide.',

        'email.unique' =>
            'Cette adresse e-mail est déjà utilisée.',

        'telephone.max' =>
            'Le numéro de téléphone est trop long.',

        'current_password_email.required' =>
            'Votre mot de passe actuel est requis pour modifier votre adresse e-mail.',
    ];

    $validator =
        Validator::make(
            $request->all(),
            $rules,
            $messages
        );

    /*
    |--------------------------------------------------------------------------
    | CONFIRMATION DU MOT DE PASSE POUR L'E-MAIL
    |--------------------------------------------------------------------------
    */

    $validator->after(
        function (
            $validator
        ) use (
            $request,
            $user,
            $emailChange
        ) {
            if (!$emailChange) {
                return;
            }

            $currentPassword =
                (string)
                $request->input(
                    'current_password_email',
                    ''
                );

            if (
                $currentPassword !== ''
                &&
                !Hash::check(
                    $currentPassword,
                    $user->password
                )
            ) {
                $validator
                    ->errors()
                    ->add(
                        'current_password_email',
                        'Le mot de passe actuel est incorrect.'
                    );
            }
        }
    );

    if ($validator->fails()) {
        return back()
            ->withErrors(
                $validator
            )
            ->withInput(
                $request->except(
                    'current_password_email'
                )
            );
    }

    $validated =
        $validator->validated();

    try {
        DB::transaction(
            function () use (
                $user,
                $validated,
                $emailChange
            ) {
                /*
                |--------------------------------------------------------------------------
                | VERROUILLER LE COMPTE
                |--------------------------------------------------------------------------
                */

                $lockedUser =
                    User::query()
                        ->lockForUpdate()
                        ->findOrFail(
                            $user->id
                        );

                /*
                |--------------------------------------------------------------------------
                | ÉTUDIANT
                |--------------------------------------------------------------------------
                */

                if ($lockedUser->isEtudiant()) {
                    $etudiant =
                        Etudiant::query()
                            ->where(
                                'user_id',
                                $lockedUser->id
                            )
                            ->lockForUpdate()
                            ->first();

                    if (!$etudiant) {
                        throw new \RuntimeException(
                            'Profil étudiant introuvable.'
                        );
                    }

                    $prenom =
                        mb_convert_case(
                            trim(
                                $validated['prenom']
                            ),
                            MB_CASE_TITLE,
                            'UTF-8'
                        );

                    $nom =
                        mb_strtoupper(
                            trim(
                                $validated['nom']
                            ),
                            'UTF-8'
                        );

                    $lockedUser->name =
                        trim(
                            $prenom
                            . ' '
                            . $nom
                        );

                    $lockedUser->email =
                        $validated[
                            'email'
                        ];

                    $lockedUser->telephone =
                        $validated[
                            'telephone'
                        ]
                        ?? null;

                    /*
                     * Une modification d'e-mail invalide
                     * les cookies remember-me existants.
                     */
                    if ($emailChange) {
                        $lockedUser->remember_token =
                            Str::random(60);
                    }

                    $lockedUser->save();

                    $etudiant->prenom =
                        $prenom;

                    $etudiant->nom =
                        $nom;

                    $etudiant->email =
                        $validated[
                            'email'
                        ];

                    $etudiant->telephone =
                        $validated[
                            'telephone'
                        ]
                        ?? null;

                    $etudiant->save();

                } else {
                    /*
                    |--------------------------------------------------------------------------
                    | ADMIN / AMBULANCIER
                    |--------------------------------------------------------------------------
                    */

                    $lockedUser->name =
                        trim(
                            $validated[
                                'name'
                            ]
                        );

                    $lockedUser->email =
                        $validated[
                            'email'
                        ];

                    $lockedUser->telephone =
                        $validated[
                            'telephone'
                        ]
                        ?? null;

                    if ($emailChange) {
                        $lockedUser->remember_token =
                            Str::random(60);
                    }

                    $lockedUser->save();
                }

                /*
                 * Si l'adresse e-mail change,
                 * les tokens API existants doivent
                 * être révoqués.
                 */
                if ($emailChange) {
                    $lockedUser
                        ->tokens()
                        ->delete();
                }
            },
            attempts: 3
        );

        /*
        |--------------------------------------------------------------------------
        | AUTRES SESSIONS
        |--------------------------------------------------------------------------
        */

        if (
            $emailChange
            &&
            config('session.driver')
                === 'database'
        ) {
            $sessionId =
                $request
                    ->session()
                    ->getId();

            $sessionTable =
                config(
                    'session.table',
                    'sessions'
                );

            DB::table(
                $sessionTable
            )
                ->where(
                    'user_id',
                    $user->id
                )
                ->where(
                    'id',
                    '<>',
                    $sessionId
                )
                ->delete();

            /*
             * Rotation de la session courante.
             */
            $request
                ->session()
                ->regenerate();
        }

        return redirect()
            ->route(
                'profile'
            )
            ->with(
                'success',
                $emailChange
                    ? 'Vos informations ont été mises à jour. Pour votre sécurité, vos autres sessions et accès API ont été déconnectés.'
                    : 'Vos informations ont été mises à jour avec succès.'
            );

    } catch (Throwable $e) {
        Log::error(
            'Erreur mise à jour profil utilisateur',
            [
                'user_id' =>
                    $user->id,

                'error' =>
                    $e->getMessage(),
            ]
        );

        return back()
            ->withInput(
                $request->except(
                    'current_password_email'
                )
            )
            ->withErrors([
                'profile' =>
                    'Impossible de mettre à jour votre profil pour le moment.',
            ]);
    }
}


    /*
    |--------------------------------------------------------------------------
    | CHANGEMENT DU MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    public function changePassword(Request $request)
{
    $user =
        $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Utilisateur non authentifié.',
        ], 401);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    $validator =
        Validator::make(
            $request->all(),
            [
                'current_password' => [
                    'required',
                    'string',
                    'current_password',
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
            ],
            [
                'current_password.required' =>
                    'Le mot de passe actuel est obligatoire.',

                'current_password.current_password' =>
                    'Le mot de passe actuel est incorrect.',

                'password.required' =>
                    'Le nouveau mot de passe est obligatoire.',

                'password.confirmed' =>
                    'La confirmation du mot de passe ne correspond pas.',
            ]
        );

    if ($validator->fails()) {
        return response()->json([
            'success' => false,

            'message' =>
                'Veuillez vérifier les informations saisies.',

            'errors' =>
                $validator->errors(),
        ], 422);
    }

    $validated =
        $validator->validated();

    /*
    |--------------------------------------------------------------------------
    | INTERDIRE LA RÉUTILISATION IMMÉDIATE
    |--------------------------------------------------------------------------
    */

    if (
        Hash::check(
            $validated['password'],
            $user->password
        )
    ) {
        return response()->json([
            'success' => false,

            'message' =>
                'Le nouveau mot de passe doit être différent du mot de passe actuel.',
        ], 422);
    }

    try {
        DB::transaction(
            function () use (
                $user,
                $validated
            ) {
                /*
                 * Nouveau mot de passe.
                 */
                $user->password =
                    Hash::make(
                        $validated['password']
                    );

                /*
                 * Invalider les anciens cookies "remember me".
                 */
                $user->remember_token =
                    Str::random(60);

                $user->save();

                /*
                 * Tous les anciens Personal Access Tokens
                 * Sanctum sont révoqués.
                 *
                 * Une nouvelle connexion API sera nécessaire.
                 */
                $user
                    ->tokens()
                    ->delete();
            },
            attempts: 3
        );

        /*
        |--------------------------------------------------------------------------
        | INVALIDER LES AUTRES SESSIONS WEB
        |--------------------------------------------------------------------------
        |
        | L'application utilise actuellement le driver database.
        |
        | On garde uniquement la session utilisée pour effectuer
        | le changement de mot de passe.
        |
        */

        if (
            config('session.driver')
            === 'database'
        ) {
            $sessionId =
                $request
                    ->session()
                    ->getId();

            $sessionTable =
                config(
                    'session.table',
                    'sessions'
                );

            DB::table(
                $sessionTable
            )
                ->where(
                    'user_id',
                    $user->id
                )
                ->where(
                    'id',
                    '<>',
                    $sessionId
                )
                ->delete();
        }

        /*
         * Rotation de la session actuelle.
         */
        $request
            ->session()
            ->regenerate();

        return response()->json([
            'success' => true,

            'message' =>
                'Votre mot de passe a été modifié avec succès. Les autres sessions et accès API ont été déconnectés.',
        ]);

    } catch (Throwable $e) {
        Log::error(
            'Erreur changement mot de passe',
            [
                'user_id' =>
                    $user->id,

                'error' =>
                    $e->getMessage(),
            ]
        );

        return response()->json([
            'success' => false,

            'message' =>
                'Impossible de modifier le mot de passe pour le moment.',
        ], 500);
    }
}

    /*
    |--------------------------------------------------------------------------
    | PHOTO DE PROFIL
    |--------------------------------------------------------------------------
    */

    public function updatePhoto(Request $request)
{
    $user =
        $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Utilisateur non authentifié.',
        ], 401);
    }

    $validator =
        Validator::make(
            $request->all(),
            [
                'photo' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                    'dimensions:max_width=4096,max_height=4096',
                ],
            ],
            [
                'photo.required' =>
                    'Veuillez sélectionner une image.',

                'photo.image' =>
                    'Le fichier sélectionné doit être une image.',

                'photo.mimes' =>
                    'Formats autorisés : JPG, JPEG, PNG et WEBP.',

                'photo.max' =>
                    'La photo ne doit pas dépasser 2 Mo.',

                'photo.dimensions' =>
                    'Les dimensions de l’image sont trop importantes.',
            ]
        );

    if ($validator->fails()) {
        return response()->json([
            'success' =>
                false,

            'message' =>
                'La photo sélectionnée n’est pas valide.',

            'errors' =>
                $validator->errors(),
        ], 422);
    }

    $file =
        $request->file(
            'photo'
        );

    /*
     * L'extension est déterminée par Laravel
     * depuis le fichier validé, et non depuis
     * le nom fourni par le navigateur.
     */
    $extension =
        strtolower(
            $file->extension()
        );

    if (
        !in_array(
            $extension,
            [
                'jpg',
                'jpeg',
                'png',
                'webp',
            ],
            true
        )
    ) {
        return response()->json([
            'success' => false,

            'message' =>
                'Le format réel de l’image n’est pas autorisé.',
        ], 422);
    }

    $filename =
        'user_'
        . $user->id
        . '_'
        . Str::uuid()
        . '.'
        . $extension;

    $oldPhoto =
        $user->photo;

    $newPath =
        null;

    try {
        $newPath =
            $file->storeAs(
                'photos',
                $filename,
                'public'
            );

        if (!$newPath) {
            throw new \RuntimeException(
                'Impossible d’enregistrer la photo.'
            );
        }

        /*
         * Sauvegarder le nouveau nom en base.
         */
        $user->photo =
            $filename;

        $user->save();

        /*
         * Ne supprimer l'ancienne photo
         * qu'une fois la nouvelle définitivement
         * associée au compte.
         */
        if ($oldPhoto) {
            Storage::disk(
                'public'
            )->delete(
                'photos/'
                . basename(
                    $oldPhoto
                )
            );
        }

        return response()->json([
            'success' =>
                true,

            'message' =>
                'Votre photo de profil a été mise à jour.',

            'photo_url' =>
                asset(
                    'storage/photos/'
                    . $filename
                ),
        ]);

    } catch (Throwable $e) {
        /*
         * Ne pas laisser un fichier orphelin
         * si l'écriture disque réussit mais
         * la sauvegarde utilisateur échoue.
         */
        if ($newPath) {
            try {
                Storage::disk(
                    'public'
                )->delete(
                    $newPath
                );
            } catch (Throwable) {
                // Ne pas masquer l'erreur principale.
            }
        }

        Log::error(
            'Erreur mise à jour photo utilisateur',
            [
                'user_id' =>
                    $user->id,

                'error' =>
                    $e->getMessage(),
            ]
        );

        return response()->json([
            'success' => false,

            'message' =>
                'Impossible de mettre à jour la photo pour le moment.',
        ], 500);
    }
}


    /*
    |--------------------------------------------------------------------------
    | ALERTES D'UN ÉTUDIANT
    |--------------------------------------------------------------------------
    */

    private function alertesEtudiantQuery(
        User $user,
        Etudiant $etudiant
    ): Builder {
        return Alerte::query()
            ->where(
                function (
                    Builder $query
                ) use (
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
                        )
                        ->orWhere(
                            function (
                                Builder $query
                            ) use ($etudiant) {
                                $query
                                    ->whereNull(
                                        'victime_etudiant_id'
                                    )
                                    ->where(
                                        'etudiant_id',
                                        $etudiant->id
                                    );
                            }
                        );
                }
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTES ACTIVES V2 + FALLBACK V1
    |--------------------------------------------------------------------------
    */

    private function alertesActivesQuery(
        Builder $query
    ): Builder {
        return $query->where(
            function (
                Builder $query
            ) {
                $query
                    ->where(
                        function (
                            Builder $query
                        ) {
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
                        function (
                            Builder $query
                        ) {
                            $query
                                ->whereNull(
                                    'statut_v2'
                                )
                                ->where(
                                    function (
                                        Builder $query
                                    ) {
                                        $query
                                            ->whereNull(
                                                'statut'
                                            )
                                            ->orWhereNotIn(
                                                'statut',
                                                [
                                                    'terminee',
                                                    'annulee',
                                                ]
                                            );
                                    }
                                );
                        }
                    );
            }
        );
    }
}