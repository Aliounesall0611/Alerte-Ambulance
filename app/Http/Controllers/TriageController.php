<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\AuditLog;
use App\Models\EvaluationTriage;
use App\Services\TriageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class TriageController extends Controller
{
    public function __construct(
        protected TriageService $triageService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | RÉÉVALUER UNE ALERTE
    |--------------------------------------------------------------------------
    |
    | Cette action est réservée pour l'instant
    | aux administrateurs.
    |
    | L'administrateur ne choisit pas directement
    | le niveau normale / elevee / critique.
    |
    | Il renseigne les nouvelles observations,
    | puis TriageService recalcule la priorité.
    |
    */

    public function reevaluer(
        Request $request,
        Alerte $alerte
    ) {
        $user =
            $request->user();

        /*
        |--------------------------------------------------------------------------
        | AUTORISATION
        |--------------------------------------------------------------------------
        */

        if (
            !$user
            ||
            !$user->isAdmin()
        ) {
            return $this->errorResponse(
                $request,
                'Seuls les administrateurs peuvent réévaluer la priorité d’une alerte.',
                403
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ALERTE ACTIVE UNIQUEMENT
        |--------------------------------------------------------------------------
        */

        if (
            !$alerte->estActiveV2()
        ) {
            return $this->errorResponse(
                $request,
                'Cette alerte est terminée et ne peut plus être réévaluée.',
                422
            );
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
                    'triage_conscience' =>
                        'required|in:'
                        . implode(
                            ',',
                            EvaluationTriage::ETATS_CONSCIENCE
                        ),

                    'triage_respiration' =>
                        'required|in:'
                        . implode(
                            ',',
                            EvaluationTriage::ETATS_RESPIRATION
                        ),

                    'triage_saignement_abondant' =>
                        'required|boolean',

                    'triage_douleur_intense' =>
                        'required|boolean',

                    'triage_traumatisme_majeur' =>
                        'required|boolean',

                    'commentaire' =>
                        'required|string|min:5|max:1000',
                ],
                [
                    'triage_conscience.required' =>
                        'Indiquez l’état de conscience observé.',

                    'triage_conscience.in' =>
                        'L’état de conscience indiqué est invalide.',

                    'triage_respiration.required' =>
                        'Indiquez l’état respiratoire observé.',

                    'triage_respiration.in' =>
                        'L’état respiratoire indiqué est invalide.',

                    'triage_saignement_abondant.required' =>
                        'Indiquez s’il existe un saignement important.',

                    'triage_saignement_abondant.boolean' =>
                        'La réponse concernant le saignement est invalide.',

                    'triage_douleur_intense.required' =>
                        'Indiquez si une douleur très intense est observée.',

                    'triage_douleur_intense.boolean' =>
                        'La réponse concernant la douleur est invalide.',

                    'triage_traumatisme_majeur.required' =>
                        'Indiquez si un traumatisme important est observé.',

                    'triage_traumatisme_majeur.boolean' =>
                        'La réponse concernant le traumatisme est invalide.',

                    'commentaire.required' =>
                        'Indiquez la raison ou le contexte de cette réévaluation.',

                    'commentaire.min' =>
                        'Le commentaire de réévaluation doit contenir au moins 5 caractères.',
                ]
            );

        if (
            $validator->fails()
        ) {
            return $this->validationErrorResponse(
                $request,
                $validator->errors()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CALCUL DU NOUVEAU TRIAGE
        |--------------------------------------------------------------------------
        */

        $triage =
            $this
                ->triageService
                ->evaluer(
                    $request
                );

        try {
            $evaluation =
                DB::transaction(
                    function () use (
                        $request,
                        $alerte,
                        $user,
                        $triage
                    ) {
                        /*
                        |--------------------------------------------------------------------------
                        | VERROUILLER L'ALERTE
                        |--------------------------------------------------------------------------
                        */

                        $alerteVerrouillee =
                            Alerte::query()
                                ->whereKey(
                                    $alerte->id
                                )
                                ->lockForUpdate()
                                ->firstOrFail();

                        /*
                         * Vérification sous verrou également.
                         */
                        if (
                            !$alerteVerrouillee
                                ->estActiveV2()
                        ) {
                            throw new RuntimeException(
                                'Cette alerte est terminée et ne peut plus être réévaluée.'
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | ÉTAT AVANT MODIFICATION
                        |--------------------------------------------------------------------------
                        */

                        $ancienEtat = [
                            'niveau_effectif' =>
                                $alerteVerrouillee
                                    ->niveau_effectif,

                            'niveau_signale' =>
                                $alerteVerrouillee
                                    ->niveau_signale,

                            'niveau_evalue' =>
                                $alerteVerrouillee
                                    ->niveau_evalue,
                        ];

                        /*
                        |--------------------------------------------------------------------------
                        | CRÉER UNE NOUVELLE ÉVALUATION HUMAINE
                        |--------------------------------------------------------------------------
                        |
                        | L'évaluation automatique initiale
                        | reste intacte.
                        |
                        */

                        $evaluation =
                            $alerteVerrouillee
                                ->evaluationsTriage()
                                ->create([
                                    'type_evaluation' =>
                                        EvaluationTriage::TYPE_HUMAINE,

                                    'evalue_par_user_id' =>
                                        $user->id,

                                    'conscience' =>
                                        $triage[
                                            'conscience'
                                        ],

                                    'respiration' =>
                                        $triage[
                                            'respiration'
                                        ],

                                    'saignement_abondant' =>
                                        $triage[
                                            'saignement_abondant'
                                        ],

                                    'douleur_intense' =>
                                        $triage[
                                            'douleur_intense'
                                        ],

                                    'traumatisme_majeur' =>
                                        $triage[
                                            'traumatisme_majeur'
                                        ],

                                    'niveau_calcule' =>
                                        $triage[
                                            'niveau_calcule'
                                        ],

                                    'version_algorithme' =>
                                        $triage[
                                            'version_algorithme'
                                        ],

                                    'commentaire' =>
                                        trim(
                                            (string)
                                            $request->input(
                                                'commentaire'
                                            )
                                        ),
                                ]);

                        /*
                        |--------------------------------------------------------------------------
                        | METTRE À JOUR LA PRIORITÉ EFFECTIVE
                        |--------------------------------------------------------------------------
                        |
                        | niveau_signale reste inchangé.
                        |
                        | niveau_evalue devient prioritaire grâce
                        | à Alerte::niveau_effectif.
                        |
                        */

                        $alerteVerrouillee
                            ->update([
                                'niveau_evalue' =>
                                    $triage[
                                        'niveau_calcule'
                                    ],
                            ]);

                        $alerteVerrouillee
                            ->refresh();

                        /*
                        |--------------------------------------------------------------------------
                        | AUDIT
                        |--------------------------------------------------------------------------
                        */

                        AuditLog::enregistrer(
                            'triage_reevaluation',
                            'alerte',
                            $alerteVerrouillee->id,
                            $ancienEtat,
                            [
                                'evaluation_triage_id' =>
                                    $evaluation->id,

                                'niveau_effectif' =>
                                    $alerteVerrouillee
                                        ->niveau_effectif,

                                'niveau_signale' =>
                                    $alerteVerrouillee
                                        ->niveau_signale,

                                'niveau_evalue' =>
                                    $alerteVerrouillee
                                        ->niveau_evalue,

                                'conscience' =>
                                    $evaluation
                                        ->conscience,

                                'respiration' =>
                                    $evaluation
                                        ->respiration,

                                'saignement_abondant' =>
                                    $evaluation
                                        ->saignement_abondant,

                                'douleur_intense' =>
                                    $evaluation
                                        ->douleur_intense,

                                'traumatisme_majeur' =>
                                    $evaluation
                                        ->traumatisme_majeur,

                                'version_algorithme' =>
                                    $evaluation
                                        ->version_algorithme,

                                'commentaire' =>
                                    $evaluation
                                        ->commentaire,
                            ],
                            $user
                        );

                        return $evaluation;
                    },
                    attempts: 3
                );

            /*
            |--------------------------------------------------------------------------
            | RECHARGER
            |--------------------------------------------------------------------------
            */

            $evaluation
                ->load(
                    'evaluateur'
                );

            $alerte
                ->refresh();

            /*
            |--------------------------------------------------------------------------
            | MESSAGE
            |--------------------------------------------------------------------------
            */

            $message =
                'Priorité réévaluée avec succès : '
                . $evaluation->niveau_label
                . '.';

            /*
            |--------------------------------------------------------------------------
            | JSON
            |--------------------------------------------------------------------------
            */

            if (
                $request->expectsJson()
                ||
                $request->is(
                    'api/*'
                )
            ) {
                return response()->json([
                    'success' =>
                        true,

                    'message' =>
                        $message,

                    'data' => [
                        'alerte_id' =>
                            $alerte->id,

                        'niveau_initial' =>
                            $alerte
                                ->niveau_signale
                            ??
                            $alerte
                                ->niveau_urgence,

                        'niveau_evalue' =>
                            $alerte
                                ->niveau_evalue,

                        'niveau_effectif' =>
                            $alerte
                                ->niveau_effectif,

                        'evaluation' =>
                            $evaluation,
                    ],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | WEB
            |--------------------------------------------------------------------------
            */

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
            Log::warning(
                'Erreur réévaluation triage',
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
            ||
            $request->is(
                'api/*'
            )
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
    | ERREUR DE VALIDATION
    |--------------------------------------------------------------------------
    */

    private function validationErrorResponse(
        Request $request,
        $errors
    ) {
        if (
            $request->expectsJson()
            ||
            $request->is(
                'api/*'
            )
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