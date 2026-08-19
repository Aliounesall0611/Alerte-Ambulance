<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AffectationService;
use App\Models\Etudiant;
use App\Models\Intervention;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password as PasswordRule;
use App\Http\Resources\UserResource;
use Throwable;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CONNEXION
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE D'INSCRIPTION
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | CONNEXION
    |--------------------------------------------------------------------------
    |
    | WEB :
    |     session Laravel.
    |
    | API :
    |     Personal Access Token Sanctum.
    |
    */

    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | NORMALISATION
        |--------------------------------------------------------------------------
        */

        $request->merge([
            'email' =>
                mb_strtolower(
                    trim(
                        (string) $request->input('email')
                    )
                ),
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $credentials =
            $request->validate(
                [
                    'email' => [
                        'required',
                        'email',
                        'max:255',
                    ],

                    'password' => [
                        'required',
                        'string',
                    ],

                    'remember' => [
                        'nullable',
                        'boolean',
                    ],
                ],
                [
                    'email.required' =>
                        'L’adresse email est obligatoire.',

                    'email.email' =>
                        'L’adresse email n’est pas valide.',

                    'password.required' =>
                        'Le mot de passe est obligatoire.',
                ]
            );

        $email =
            $credentials['email'];

        $password =
            $credentials['password'];

        $remember =
            $request->boolean('remember');

        /*
        |--------------------------------------------------------------------------
        | PROTECTION CONTRE LES TENTATIVES RÉPÉTÉES
        |--------------------------------------------------------------------------
        */

        $throttleKey =
            $this->loginThrottleKey(
                $email,
                $request
            );

        if (
            RateLimiter::tooManyAttempts(
                $throttleKey,
                5
            )
        ) {
            $seconds =
                RateLimiter::availableIn(
                    $throttleKey
                );

            $message =
                'Trop de tentatives de connexion. '
                . 'Réessayez dans '
                . $seconds
                . ' seconde'
                . ($seconds > 1 ? 's' : '')
                . '.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        $message,

                    'retry_after' =>
                        $seconds,
                ], 429);
            }

            throw ValidationException::withMessages([
                'email' =>
                    $message,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | RECHERCHE DU COMPTE
        |--------------------------------------------------------------------------
        */

        $user =
            User::query()
                ->where(
                    'email',
                    $email
                )
                ->first();

        /*
        |--------------------------------------------------------------------------
        | IDENTIFIANTS INVALIDES
        |--------------------------------------------------------------------------
        */

        if (
            !$user
            ||
            !Hash::check(
                $password,
                $user->password
            )
        ) {
            RateLimiter::hit(
                $throttleKey,
                60
            );

            $message =
                'Email ou mot de passe incorrect.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        $message,
                ], 422);
            }

            throw ValidationException::withMessages([
                'email' =>
                    $message,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | COMPTE DÉSACTIVÉ
        |--------------------------------------------------------------------------
        */

        if (!$user->is_active) {
            RateLimiter::hit(
    $throttleKey,
    60
);

            $message =
                'Votre compte est désactivé. '
                . 'Contactez l’administration.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        $message,
                ], 403);
            }

            throw ValidationException::withMessages([
                'email' =>
                    $message,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CONNEXION VALIDÉE
        |--------------------------------------------------------------------------
        */

        RateLimiter::hit(
    $throttleKey,
    60
);

        /*
         * Si le coût de hash a évolué,
         * Laravel remet automatiquement
         * le mot de passe au format actuel.
         */
        if (
            Hash::needsRehash(
                $user->password
            )
        ) {
            $user->password =
                Hash::make(
                    $password
                );
        }

        $user->last_login_at =
            now();

        $user->save();

        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        */

        if ($this->isApiRequest($request)) {
            $token =
                $user
                    ->createToken(
                        'api-token'
                    )
                    ->plainTextToken;

            return response()->json([
                'success' =>
                    true,

                'message' =>
                    'Connexion réussie.',

                'token_type' =>
                    'Bearer',

                'token' =>
                    $token,

                'user' =>
    (new UserResource(
        $this->userPourApi(
            $user
        )
    ))->resolve(
        $request
    ),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | WEB
        |--------------------------------------------------------------------------
        */

        Auth::login(
            $user,
            $remember
        );

        $request
            ->session()
            ->regenerate();

        return redirect()
            ->intended(
                route('dashboard')
            )
            ->with(
                'success',
                'Bienvenue '
                . $user->name
                . '.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | INSCRIPTION ÉTUDIANT
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | NORMALISATION
        |--------------------------------------------------------------------------
        */

        $request->merge([
            'prenom' =>
                trim(
                    (string) $request->input(
                        'prenom'
                    )
                ),

            'nom' =>
                trim(
                    (string) $request->input(
                        'nom'
                    )
                ),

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

            'telephone' =>
                trim(
                    (string) $request->input(
                        'telephone'
                    )
                ),

            'filiere' =>
                trim(
                    (string) $request->input(
                        'filiere'
                    )
                ),
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        $data =
            $request->validate(
                [
                    'prenom' => [
                        'required',
                        'string',
                        'max:255',
                    ],

                    'nom' => [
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

                    'classe' => [
                        'required',
                        'string',

                        Rule::in([
                            'L1',
                            'L2',
                            'L3',
                            'M1',
                            'M2',
                        ]),
                    ],

                    'filiere' => [
                        'required',
                        'string',
                        'max:255',
                    ],

                    'telephone' => [
                        'required',
                        'string',
                        'max:20',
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
                    'prenom.required' =>
                        'Le prénom est obligatoire.',

                    'nom.required' =>
                        'Le nom est obligatoire.',

                    'code_permanent.required' =>
                        'Le code permanent est obligatoire.',

                    'code_permanent.unique' =>
                        'Ce code permanent est déjà enregistré.',

                    'classe.required' =>
                        'Le niveau d’étude est obligatoire.',

                    'classe.in' =>
                        'Le niveau sélectionné n’est pas valide.',

                    'filiere.required' =>
                        'La filière est obligatoire.',

                    'telephone.required' =>
                        'Le numéro de téléphone est obligatoire.',

                    'email.required' =>
                        'L’adresse email est obligatoire.',

                    'email.email' =>
                        'L’adresse email n’est pas valide.',

                    'email.unique' =>
                        'Cette adresse email est déjà utilisée.',

                    'password.required' =>
                        'Le mot de passe est obligatoire.',

                    'password.min' =>
                        'Le mot de passe doit contenir au moins 8 caractères.',

                    'password.confirmed' =>
                        'La confirmation du mot de passe ne correspond pas.',
                ]
            );

        /*
        |--------------------------------------------------------------------------
        | CRÉATION TRANSACTIONNELLE
        |--------------------------------------------------------------------------
        */

        try {
            $user =
                DB::transaction(
                    function () use ($data) {
                        /*
                        |--------------------------------------------------------------------------
                        | COMPTE UTILISATEUR
                        |--------------------------------------------------------------------------
                        */

                        $user =
                            new User();

                        $user->name =
                            trim(
                                $data['prenom']
                                . ' '
                                . $data['nom']
                            );

                        $user->email =
                            $data['email'];

                        $user->telephone =
                            $data['telephone'];

                        $user->password =
                            Hash::make(
                                $data['password']
                            );

                        /*
                         * Une inscription publique
                         * ne peut créer qu'un étudiant.
                         */
                        $user->role =
                            'etudiant';

                        $user->is_active =
                            true;

                        $user->save();

                        /*
                        |--------------------------------------------------------------------------
                        | PROFIL ÉTUDIANT
                        |--------------------------------------------------------------------------
                        */

                        $etudiant =
                            new Etudiant();

                        $etudiant->user_id =
                            $user->id;

                        $etudiant->nom =
                            mb_strtoupper(
                                trim(
                                    $data['nom']
                                )
                            );

                        $etudiant->prenom =
                            $this->normaliserPrenom(
                                $data['prenom']
                            );

                        $etudiant->code_permanent =
                            $data[
                                'code_permanent'
                            ];

                        /*
                         * Compatibilité avec le schéma actuel :
                         * users reste la source principale pour
                         * les informations de compte.
                         */
                        $etudiant->email =
                            $data['email'];

                        $etudiant->telephone =
                            $data['telephone'];

                        $etudiant->classe =
                            $data['classe'];

                        $etudiant->filiere =
                            trim(
                                $data['filiere']
                            );

                        $etudiant->save();

                        return $user;
                    },
                    attempts: 3
                );

        } catch (Throwable $e) {
            Log::error(
                'Inscription étudiant impossible',
                [

                    'error' =>
                        $e->getMessage(),
                        'ip' =>
            $request->ip(),
                ]
            );

            $message =
                'Impossible de créer votre compte pour le moment. '
                . 'Veuillez réessayer.';

            if ($this->isApiRequest($request)) {
                return response()->json([
                    'success' =>
                        false,

                    'message' =>
                        $message,
                ], 500);
            }

            return back()
                ->withErrors([
                    'email' =>
                        $message,
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        |
        | Pour l'API, l'inscription connecte directement
        | l'utilisateur via un token Sanctum.
        |
        */

        if ($this->isApiRequest($request)) {
            $user->last_login_at =
                now();

            $user->save();

            $token =
                $user
                    ->createToken(
                        'api-token'
                    )
                    ->plainTextToken;

            return response()->json([
                'success' =>
                    true,

                'message' =>
                    'Compte étudiant créé avec succès.',

                'token_type' =>
                    'Bearer',

                'token' =>
                    $token,

               'user' =>
    (new UserResource(
        $this->userPourApi(
            $user
        )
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
            ->route('login')
            ->with(
                'success',
                'Votre compte a été créé avec succès. '
                . 'Vous pouvez maintenant vous connecter.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DÉCONNEXION
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | API
        |--------------------------------------------------------------------------
        */

        if ($this->isApiRequest($request)) {
            $token =
                $request
                    ->user()
                    ?->currentAccessToken();

            if (
                $token
                &&
                method_exists(
                    $token,
                    'delete'
                )
            ) {
                $token->delete();
            }

            return response()->json([
                'success' =>
                    true,

                'message' =>
                    'Déconnexion réussie.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | WEB
        |--------------------------------------------------------------------------
        */

        Auth::logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Vous avez été déconnecté avec succès.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | UTILISATEUR CONNECTÉ - API
    |--------------------------------------------------------------------------
    */

    public function me(Request $request)
    {
        $user =
            $request->user();

        $context = [];

        /*
        |--------------------------------------------------------------------------
        | ÉTUDIANT
        |--------------------------------------------------------------------------
        */

        if ($user->isEtudiant()) {
            $user->load(
                'etudiant'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBULANCIER V2
        |--------------------------------------------------------------------------
        |
        | On ne s'appuie plus sur users -> ambulances / chauffeur_id
        | pour déterminer son véhicule de service.
        |
        */

        if ($user->isAmbulancier()) {
            $affectationActive =
                AffectationService::query()
                    ->with('ambulance')
                    ->actives()
                    ->where(
                        'ambulancier_user_id',
                        $user->id
                    )
                    ->latest(
                        'debut_service'
                    )
                    ->first();

            $interventionActive =
                Intervention::query()
                    ->with([
                        'ambulance',
                        'alerte',
                    ])
                    ->actives()
                    ->where(
                        'ambulancier_user_id',
                        $user->id
                    )
                    ->latest(
                        'affectee_at'
                    )
                    ->first();

            $context = [
                'affectation_service_active' =>
                    $affectationActive,

                'ambulance_service' =>
                    $affectationActive
                        ?->ambulance,

                'intervention_active' =>
                    $interventionActive,
            ];
        }

        return response()->json([
            'success' =>
                true,

            'user' =>
    (new UserResource(
        $this->userPourApi(
            $user
        )
    ))->resolve(
        $request
    ),

            'context' =>
                $context,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFICATION TOKEN
    |--------------------------------------------------------------------------
    */

    public function verifyToken(
        Request $request
    ) {
        return response()->json([
            'success' =>
                true,

            'message' =>
                'Token valide.',

          'user' =>
    (new UserResource(
        $this->userPourApi(
            $user
        )
    ))->resolve(
        $request
    ),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UTILITAIRES
    |--------------------------------------------------------------------------
    */

    private function isApiRequest(
        Request $request
    ): bool {
        /*
         * Les routes API sont explicitement séparées
         * des routes web dans le projet.
         *
         * On évite donc de générer accidentellement
         * un token parce qu'une page web aurait envoyé
         * Accept: application/json.
         */
        return $request->is('api/*');
    }

    private function loginThrottleKey(
        string $email,
        Request $request
    ): string {
        return
            'login|'
            . mb_strtolower($email)
            . '|'
            . $request->ip();
    }

    private function normaliserPrenom(
        string $prenom
    ): string {
        $prenom =
            trim($prenom);

        if ($prenom === '') {
            return '';
        }

        return mb_convert_case(
            $prenom,
            MB_CASE_TITLE,
            'UTF-8'
        );
    }

    //helper

    private function userPourApi(
    User $user
): array {
    $data = [
        'id' =>
            $user->id,

        'name' =>
            $user->name,

        'email' =>
            $user->email,

        'role' =>
            $user->role,

        'telephone' =>
            $user->telephone,

        'photo' =>
            $user->photo,

        'is_active' =>
            (bool) $user->is_active,

        'last_login_at' =>
            $user->last_login_at,
    ];

    if ($user->isEtudiant()) {
        $user->loadMissing(
            'etudiant'
        );

        if ($user->etudiant) {
            $data['etudiant'] = [
                'id' =>
                    $user
                        ->etudiant
                        ->id,

                'nom' =>
                    $user
                        ->etudiant
                        ->nom,

                'prenom' =>
                    $user
                        ->etudiant
                        ->prenom,

                'code_permanent' =>
                    $user
                        ->etudiant
                        ->code_permanent,

                'classe' =>
                    $user
                        ->etudiant
                        ->classe,

                'filiere' =>
                    $user
                        ->etudiant
                        ->filiere,
            ];
        }
    }

    return $data;
}
}