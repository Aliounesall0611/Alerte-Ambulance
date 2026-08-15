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
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        /*
         * Normalisation avant validation.
         */
        $request->merge([
            'email' => strtolower(
                trim(
                    (string) $request->input('email')
                )
            ),

            'telephone' => $request->filled('telephone')
                ? trim(
                    (string) $request->input('telephone')
                )
                : null,
        ]);

        /*
         * Les étudiants ont nom/prénom dans leur profil métier.
         * Les autres utilisent simplement User::name.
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
                    Rule::unique('users', 'email')
                        ->ignore($user->id),
                ],

                'telephone' => [
                    'nullable',
                    'string',
                    'max:20',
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
                    Rule::unique('users', 'email')
                        ->ignore($user->id),
                ],

                'telephone' => [
                    'nullable',
                    'string',
                    'max:20',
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
        ];

        $validated = $request->validate(
            $rules,
            $messages
        );

        try {
            DB::transaction(
                function () use (
                    $user,
                    $validated
                ) {
                    /*
                     * Étudiant :
                     * User + profil Etudiant doivent rester synchronisés.
                     */
                    if ($user->isEtudiant()) {
                        $etudiant = Etudiant::query()
                            ->where(
                                'user_id',
                                $user->id
                            )
                            ->lockForUpdate()
                            ->first();

                        if (!$etudiant) {
                            throw new \RuntimeException(
                                'Profil étudiant introuvable.'
                            );
                        }

                        $prenom = mb_convert_case(
                            trim($validated['prenom']),
                            MB_CASE_TITLE,
                            'UTF-8'
                        );

                        $nom = mb_strtoupper(
                            trim($validated['nom']),
                            'UTF-8'
                        );

                        $user->name =
                            trim(
                                $prenom . ' ' . $nom
                            );

                        $user->email =
                            $validated['email'];

                        $user->telephone =
                            $validated['telephone']
                            ?? null;

                        $user->save();

                        $etudiant->prenom =
                            $prenom;

                        $etudiant->nom =
                            $nom;

                        $etudiant->email =
                            $validated['email'];

                        $etudiant->telephone =
                            $validated['telephone']
                            ?? null;

                        $etudiant->save();

                        return;
                    }

                    /*
                     * Administrateur / ambulancier.
                     */
                    $user->name =
                        trim(
                            $validated['name']
                        );

                    $user->email =
                        $validated['email'];

                    $user->telephone =
                        $validated['telephone']
                        ?? null;

                    $user->save();
                },
                3
            );

            return redirect()
                ->route('profile')
                ->with(
                    'success',
                    'Vos informations ont été mises à jour avec succès.'
                );

        } catch (Throwable $e) {
            Log::error(
                'Erreur mise à jour profil utilisateur',
                [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]
            );

            return back()
                ->withInput()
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
        $validator = Validator::make(
            $request->all(),
            [
                'current_password' => [
                    'required',
                    'string',
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
            ],
            [
                'current_password.required' =>
                    'Le mot de passe actuel est obligatoire.',

                'password.required' =>
                    'Le nouveau mot de passe est obligatoire.',

                'password.min' =>
                    'Le nouveau mot de passe doit contenir au moins 8 caractères.',

                'password.confirmed' =>
                    'La confirmation du mot de passe ne correspond pas.',
            ]
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Veuillez vérifier les informations saisies.',
                    'errors' =>
                        $validator->errors(),
                ],
                422
            );
        }

        $user = $request->user();

        if (
            !$user
            ||
            !Hash::check(
                $request->input('current_password'),
                $user->password
            )
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Le mot de passe actuel est incorrect.',
                ],
                422
            );
        }

        /*
         * Empêcher de remettre exactement le même mot de passe.
         */
        if (
            Hash::check(
                $request->input('password'),
                $user->password
            )
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Le nouveau mot de passe doit être différent du mot de passe actuel.',
                ],
                422
            );
        }

        try {
            $user->password =
                Hash::make(
                    $request->input('password')
                );

            $user->save();

            return response()->json([
                'success' => true,
                'message' =>
                    'Votre mot de passe a été modifié avec succès.',
            ]);

        } catch (Throwable $e) {
            Log::error(
                'Erreur changement mot de passe',
                [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]
            );

            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Impossible de modifier le mot de passe pour le moment.',
                ],
                500
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PHOTO DE PROFIL
    |--------------------------------------------------------------------------
    */

    public function updatePhoto(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'photo' => [
                    'required',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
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
            ]
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'La photo sélectionnée n’est pas valide.',
                    'errors' =>
                        $validator->errors(),
                ],
                422
            );
        }

        $user = $request->user();

        if (!$user) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Utilisateur non authentifié.',
                ],
                401
            );
        }

        $file = $request->file('photo');

        $extension =
            strtolower(
                $file->getClientOriginalExtension()
            );

        $filename =
            'user_' .
            $user->id .
            '_' .
            Str::uuid() .
            '.' .
            $extension;

        $oldPhoto =
            $user->photo;

        try {
            $path = $file->storeAs(
                'photos',
                $filename,
                'public'
            );

            if (!$path) {
                throw new \RuntimeException(
                    'Impossible d’enregistrer la photo.'
                );
            }

            $user->photo =
                $filename;

            $user->save();

            /*
             * Suppression de l'ancienne photo uniquement
             * après sauvegarde réussie de la nouvelle.
             */
            if ($oldPhoto) {
                Storage::disk('public')
                    ->delete(
                        'photos/' .
                        $oldPhoto
                    );
            }

            return response()->json([
                'success' => true,

                'message' =>
                    'Votre photo de profil a été mise à jour.',

                'photo_url' =>
                    asset(
                        'storage/photos/' .
                        $filename
                    ),
            ]);

        } catch (Throwable $e) {
            Log::error(
                'Erreur mise à jour photo utilisateur',
                [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]
            );

            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Impossible de mettre à jour la photo pour le moment.',
                ],
                500
            );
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
