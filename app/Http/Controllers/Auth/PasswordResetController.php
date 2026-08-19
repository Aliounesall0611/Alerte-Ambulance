<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Support\Facades\DB;
use Throwable;

class PasswordResetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE : MOT DE PASSE OUBLIÉ
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }


    /*
    |--------------------------------------------------------------------------
    | ENVOYER LE LIEN DE RÉINITIALISATION
    |--------------------------------------------------------------------------
    */

    public function sendResetLink(Request $request)
    {
        /*
         * Normalisation de l'e-mail avant validation.
         */
        $request->merge([
            'email' => strtolower(
                trim(
                    (string) $request->input('email')
                )
            ),
        ]);

        $validated = $request->validate(
            [
                'email' => [
                    'required',
                    'email',
                    'max:255',
                ],
            ],
            [
                'email.required' =>
                    'Veuillez saisir votre adresse e-mail.',

                'email.email' =>
                    'Veuillez saisir une adresse e-mail valide.',
            ]
        );

        try {
            /*
             * On demande uniquement les comptes actifs.
             *
             * Cela évite de permettre la récupération
             * d'un compte explicitement désactivé.
             */
            $status = Password::sendResetLink([
                'email' =>
                    $validated['email'],

                'is_active' =>
                    true,
            ]);

            /*
             * IMPORTANT :
             *
             * On ne dit jamais publiquement :
             *
             * "cet e-mail n'existe pas"
             *
             * afin d'éviter l'énumération des comptes.
             */
            if (
                $status === Password::RESET_LINK_SENT
                ||
                $status === Password::INVALID_USER
            ) {
                return back()->with(
                    'status',
                    'Si un compte actif correspond à cette adresse e-mail, un lien de réinitialisation vient de lui être envoyé.'
                );
            }

            /*
             * Laravel peut temporairement limiter
             * les demandes répétées.
             */
            if (
                $status === Password::RESET_THROTTLED
            ) {
                return back()
                    ->withInput(
                        $request->only('email')
                    )
                    ->withErrors([
                        'email' =>
                            'Une demande a déjà été effectuée récemment. Veuillez patienter avant de réessayer.',
                    ]);
            }

            return back()
                ->withInput(
                    $request->only('email')
                )
                ->withErrors([
                    'email' =>
                        'Impossible d’envoyer le lien pour le moment. Veuillez réessayer.',
                ]);

        } catch (Throwable $e) {
            Log::error(
                'Erreur envoi lien réinitialisation mot de passe',
                [
                    /*
                     * Pas besoin d'enregistrer l'e-mail
                     * complet dans les logs.
                     */
                    'error' =>
                        $e->getMessage(),

                    'ip' =>
                        $request->ip(),
                ]
            );

            return back()
                ->withInput(
                    $request->only('email')
                )
                ->withErrors([
                    'email' =>
                        'Le service de récupération est momentanément indisponible. Veuillez réessayer plus tard.',
                ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE : NOUVEAU MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    public function showResetPassword(
        Request $request,
        string $token
    ) {
        return view(
            'auth.reset-password',
            [
                'token' =>
                    $token,

                'email' =>
                    strtolower(
                        trim(
                            (string) $request->query(
                                'email',
                                ''
                            )
                        )
                    ),
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RÉINITIALISER LE MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        /*
         * L'e-mail revient généralement dans l'URL
         * générée par Laravel.
         */
        $request->merge([
            'email' => strtolower(
                trim(
                    (string) $request->input('email')
                )
            ),
        ]);

        $validated = $request->validate(
            [
                'token' => [
                    'required',
                    'string',
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                ],

                'password' => [
                    'required',
                    'confirmed',

                    PasswordRule::min(12)
    ->letters()
    ->mixedCase()
    ->numbers(),
                ],
            ],
            [
                'token.required' =>
                    'Le lien de réinitialisation est invalide.',

                'email.required' =>
                    'L’adresse e-mail est obligatoire.',

                'email.email' =>
                    'L’adresse e-mail n’est pas valide.',

                'password.required' =>
                    'Veuillez choisir un nouveau mot de passe.',

                'password.confirmed' =>
                    'La confirmation du mot de passe ne correspond pas.',
            ]
        );

        try {
            $status = Password::reset(
                [
                    'email' =>
                        $validated['email'],

                    'is_active' =>
                        true,

                    'password' =>
                        $validated['password'],

                    'password_confirmation' =>
                        $request->input(
                            'password_confirmation'
                        ),

                    'token' =>
                        $validated['token'],
                ],

            function (
    User $user,
    string $password
) {
    /*
    |--------------------------------------------------------------------------
    | MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    $user->forceFill([
        'password' =>
            Hash::make(
                $password
            ),

        /*
         * Invalider les anciens cookies remember-me.
         */
        'remember_token' =>
            Str::random(60),
    ])->save();

    /*
    |--------------------------------------------------------------------------
    | TOKENS SANCTUM
    |--------------------------------------------------------------------------
    |
    | Toute récupération de compte invalide
    | tous les tokens API existants.
    |
    */

    $user
        ->tokens()
        ->delete();

    /*
    |--------------------------------------------------------------------------
    | SESSIONS WEB
    |--------------------------------------------------------------------------
    |
    | Le reset est effectué en mode guest.
    |
    | Toutes les anciennes sessions authentifiées
    | doivent donc être supprimées.
    |
    */

    if (
        config('session.driver')
        === 'database'
    ) {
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
            ->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | ÉVÉNEMENT
    |--------------------------------------------------------------------------
    */

    event(
        new PasswordReset(
            $user
        )
    );
}
            );

            if (
                $status === Password::PASSWORD_RESET
            ) {
                return redirect()
                    ->route('login')
                    ->with(
                        'status',
                        'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.'
                    );
            }

            if (
               $status === Password::INVALID_TOKEN
    ||
    $status === Password::INVALID_USER
) {
    return back()
        ->withInput(
            $request->only(
                'email'
            )
        )
        ->withErrors([
            'email' =>
                'Ce lien de réinitialisation est invalide ou a expiré. Veuillez effectuer une nouvelle demande.',
        ]);
            }

            if (
                $status === Password::INVALID_USER
            ) {
                return back()
                    ->withErrors([
                        'email' =>
                            'Impossible de réinitialiser ce compte.',
                    ]);
            }

            return back()
                ->withInput(
                    $request->only('email')
                )
                ->withErrors([
                    'email' =>
                        'Impossible de réinitialiser le mot de passe. Veuillez effectuer une nouvelle demande.',
                ]);

        } catch (Throwable $e) {
            Log::error(
                'Erreur réinitialisation mot de passe',
                [
                    'error' =>
                        $e->getMessage(),

                    'ip' =>
                        $request->ip(),
                ]
            );

            return back()
                ->withInput(
                    $request->only('email')
                )
                ->withErrors([
                    'email' =>
                        'Une erreur est survenue lors de la réinitialisation du mot de passe.',
                ]);
        }
    }
}